<?php

namespace App\Http\Controllers\Public;

use App\Enums\FactCheckSource;
use App\Enums\FactCheckStatus;
use App\Enums\LinkRisk;
use App\Http\Controllers\Controller;
use App\Http\Requests\FactCheck\PrecheckRequest;
use App\Http\Requests\FactCheck\PublicIndexRequest;
use App\Http\Requests\FactCheck\ReportRequest;
use App\Mail\AdminFactCheckNotificationMail;
use App\Models\FactCheck;
use App\Services\Moderation\ContentModerationService;
use App\Services\Moderation\ModerationResult;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;

class FactCheckController extends Controller
{
    private const RECEIVED = 'Laporan diterima dan menunggu verifikasi admin.';

    private const DAY = 86400;

    public function index(PublicIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();

        // Versi online baca-saja memakai salinan database yang bisa jadi belum punya tabel ini.
        if (config('app.read_only') && ! Schema::hasTable('fact_checks')) {
            return ApiResponse::success([], 'Daftar cek fakta.', ['current_page' => 1, 'last_page' => 1, 'per_page' => 10, 'total' => 0]);
        }

        $page = FactCheck::query()
            ->published()
            ->search($filters['search'] ?? null)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10);

        return ApiResponse::success(
            $page->getCollection()->map(fn (FactCheck $f) => $this->present($f))->all(),
            'Daftar cek fakta.',
            ['current_page' => $page->currentPage(), 'last_page' => $page->lastPage(), 'per_page' => $page->perPage(), 'total' => $page->total()],
        );
    }

    public function show(string $id): JsonResponse
    {
        // Belum terbit dan tidak ada dijawab sama, supaya keberadaan laporan tidak bocor.
        abort_if(config('app.read_only') && ! Schema::hasTable('fact_checks'), 404);
        $factCheck = FactCheck::query()->published()->findOrFail($id);

        return ApiResponse::success($this->present($factCheck), 'Detail cek fakta.');
    }

    public function precheck(PrecheckRequest $request, ContentModerationService $moderation): JsonResponse
    {
        $input = $request->validated();
        // The read-only demo database may predate the moderation tables.
        if (config('app.read_only') && ! Schema::hasTable('blocked_words')) {
            return ApiResponse::success(['ok' => true, 'issues' => []], 'Isian dapat dikirim.');
        }

        // Runs on every typing pause, so it uses local rules only.
        $result = $moderation->check($input['catatan'] ?? null, $input['link'] ?? '', persist: false, external: false);

        return ApiResponse::success([
            'ok' => $result->ok(),
            'issues' => $result->issues,
        ], $result->ok() ? 'Isian dapat dikirim.' : 'Ada isian yang perlu diperbaiki.');
    }

    public function report(ReportRequest $request, ContentModerationService $moderation): JsonResponse
    {
        $validated = $request->validated();
        $catatan = $validated['catatan'] ?? null;
        $ipHash = hash_hmac('sha256', (string) $request->ip(), (string) config('app.key'));

        $pauseKey = "factcheck:pause:{$ipHash}";
        $pausedUntil = (int) Cache::get($pauseKey, 0);
        if ($pausedUntil > now()->timestamp) {
            return ApiResponse::error(
                'Beberapa kiriman terakhir ditolak, jadi pengiriman dijeda 10 menit. Ini bukan pemblokiran permanen; silakan coba lagi nanti.',
                [],
                429,
            )->header('Retry-After', (string) ($pausedUntil - now()->timestamp));
        }

        // The slot is taken before any service is called, so parallel requests cannot overshoot.
        $quotaKey = "factcheck:quota:{$ipHash}";
        $limit = (int) config('factcheck.reports_per_day');
        if (RateLimiter::hit($quotaKey, self::DAY) > $limit) {
            return ApiResponse::error(
                "Batas {$limit} kiriman per 24 jam dari jaringan ini sudah tercapai. Silakan coba lagi nanti.",
                [],
                429,
            )->header('Retry-After', (string) RateLimiter::availableIn($quotaKey));
        }

        $result = $moderation->check($catatan, $validated['link'] ?? '', persist: true, ipHash: $ipHash);
        if (! $result->ok()) {
            // Local rejections cost nothing, so the slot is returned. An AI rejection used the quota.
            if (! in_array('AI_MODERATION', array_column($result->issues, 'code'), true)) {
                RateLimiter::decrement($quotaKey, self::DAY);
            }
            $this->countBlocked($ipHash, $pauseKey);

            return ApiResponse::error($result->issues[0]['message'], $result->errors(), 422);
        }

        // Kunci per URL supaya dua kiriman bersamaan tidak membuat dua antrean.
        $store = fn () => $this->storeReport($result, $validated['kategori'], $catatan);
        [$factCheck, $isNew] = $result->link
            ? Cache::lock('factcheck:report:'.FactCheck::hashUrl($result->link->normalizedUrl), 10)->block(5, $store)
            : $store();

        if ($isNew) {
            $this->notifyAdmin($factCheck);
        }

        return ApiResponse::success(['id' => $factCheck->id], self::RECEIVED, [], $isNew ? 201 : 200);
    }

    /** @return array{0: FactCheck, 1: bool} */
    private function storeReport(ModerationResult $result, string $kategori, ?string $catatan): array
    {
        $link = $result->link;

        // Reports without a link are never merged: there is nothing reliable to compare.
        $existing = $link ? FactCheck::query()->pending()
            ->where('source_url_hash', FactCheck::hashUrl($link->normalizedUrl))
            ->first() : null;
        if ($existing) {
            $existing->increment('report_count');

            return [$existing, false];
        }

        $notes = array_filter([
            $link?->note,
            $result->aiFlagged ? 'Catatan pelapor ditandai AI untuk ditinjau.' : null,
        ]);

        return [FactCheck::create([
            'source' => FactCheckSource::REPORT,
            'status' => FactCheckStatus::UNCONFIRMED,
            'published_at' => null,
            'title' => $link ? mb_substr('Laporan: '.$link->host, 0, 200) : 'Laporan tanpa link',
            'claim' => $catatan ?? 'Laporan link: '.$link->normalizedUrl,
            'verdict_explanation' => null,
            'source_url' => $link?->normalizedUrl,
            'reporter_note' => $catatan,
            'kategori' => $kategori,
            'link_risk' => $result->aiFlagged ? LinkRisk::SUSPICIOUS : ($link?->risk ?? LinkRisk::UNVERIFIED),
            'link_risk_note' => $notes ? mb_substr(implode(' ', $notes), 0, 500) : null,
        ]), true];
    }

    private function countBlocked(string $ipHash, string $pauseKey): void
    {
        $key = "factcheck:blocked:{$ipHash}";
        $hits = RateLimiter::hit($key, (int) config('moderation.cooldown.window_seconds'));

        if ($hits >= (int) config('moderation.cooldown.max_blocked')) {
            $pause = (int) config('moderation.cooldown.pause_seconds');
            Cache::put($pauseKey, now()->timestamp + $pause, $pause);
            RateLimiter::clear($key);
        }
    }

    private function notifyAdmin(FactCheck $factCheck): void
    {
        try {
            $to = config('factcheck.notify_email') ?: config('mail.from.address');
            Mail::to($to)->queue(new AdminFactCheckNotificationMail($factCheck));
        } catch (\Throwable $e) {
            // Laporan sudah tersimpan; kegagalan email tidak boleh menggagalkan pelapor.
            Log::warning('Email notifikasi cek fakta gagal.', ['fact_check_id' => $factCheck->id, 'error' => $e::class]);
        }
    }

    /** Daftar kolom publik ditulis eksplisit agar data internal tidak pernah ikut terkirim. */
    private function present(FactCheck $f): array
    {
        return [
            'id' => $f->id,
            'title' => $f->title,
            'claim' => $f->claim,
            'status' => $f->status->value,
            'verdict_explanation' => $f->verdict_explanation,
            'source' => $f->source->value,
            'source_url' => $f->source_url,
            'kategori' => $f->kategori,
            'published_at' => $f->published_at?->toIso8601String(),
        ];
    }
}
