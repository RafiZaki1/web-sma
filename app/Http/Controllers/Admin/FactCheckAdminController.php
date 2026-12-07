<?php

namespace App\Http\Controllers\Admin;

use App\Enums\FactCheckSource;
use App\Enums\LinkRisk;
use App\Http\Controllers\Controller;
use App\Http\Requests\FactCheck\AdminIndexRequest;
use App\Http\Requests\FactCheck\BlockedDomainRequest;
use App\Http\Requests\FactCheck\BlockedWordRequest;
use App\Http\Requests\FactCheck\ModerationLogRequest;
use App\Http\Requests\FactCheck\StoreFactCheckRequest;
use App\Http\Requests\FactCheck\UpdateFactCheckRequest;
use App\Models\BlockedDomain;
use App\Models\BlockedWord;
use App\Models\FactCheck;
use App\Models\ModerationLog;
use App\Services\Moderation\LinkInspector;
use App\Support\ApiResponse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

class FactCheckAdminController extends Controller
{
    public function index(AdminIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $state = $filters['state'] ?? 'all';

        $page = FactCheck::query()
            ->when($state === 'pending', fn ($q) => $q->pending())
            ->when($state === 'published', fn ($q) => $q->published())
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['source'] ?? null, fn ($q, $source) => $q->where('source', $source))
            ->search($filters['search'] ?? null)
            ->orderByRaw('CASE WHEN published_at IS NULL THEN 0 ELSE 1 END')
            ->orderByDesc('report_count')
            ->orderByDesc('created_at')
            ->paginate(15);

        $page->getCollection()->each->makeVisible('reporter_note');

        return ApiResponse::success($page->items(), 'Daftar cek fakta.', $this->meta($page) + [
            'pending_count' => FactCheck::query()->pending()->count(),
        ]);
    }

    public function show(FactCheck $factCheck): JsonResponse
    {
        return $this->one($factCheck, 'Detail cek fakta.');
    }

    public function store(StoreFactCheckRequest $request, LinkInspector $links): JsonResponse
    {
        $data = $this->normalizeUrl($request->validated(), $links);

        $factCheck = FactCheck::create($data + [
            'source' => FactCheckSource::ADMIN,
            'link_risk' => LinkRisk::UNVERIFIED,
            'published_at' => now(),
            'reviewed_at' => now(),
        ]);

        return $this->one($factCheck->refresh(), 'Klarifikasi diterbitkan.', 201);
    }

    public function update(UpdateFactCheckRequest $request, FactCheck $factCheck, LinkInspector $links): JsonResponse
    {
        $data = $this->normalizeUrl($request->validated(), $links);

        if ($factCheck->published_at && array_key_exists('verdict_explanation', $data) && blank($data['verdict_explanation'])) {
            return $this->explanationRequired('Penjelasan tidak boleh dikosongkan selama klarifikasi masih tayang.');
        }

        // Penilaian risiko berlaku untuk link lama; link baru belum diperiksa.
        if (array_key_exists('source_url', $data) && $data['source_url'] !== $factCheck->source_url) {
            $data['link_risk'] = LinkRisk::UNVERIFIED;
            $data['link_risk_note'] = null;
        }

        $factCheck->fill($data + ['reviewed_at' => now()])->save();

        return $this->one($factCheck, 'Perubahan disimpan.');
    }

    public function publish(FactCheck $factCheck): JsonResponse
    {
        if (blank($factCheck->verdict_explanation)) {
            return $this->explanationRequired('Isi penjelasan terlebih dahulu sebelum menerbitkan.');
        }

        $factCheck->fill(['published_at' => $factCheck->published_at ?? now(), 'reviewed_at' => now()])->save();

        return $this->one($factCheck, 'Klarifikasi diterbitkan.');
    }

    public function unpublish(FactCheck $factCheck): JsonResponse
    {
        $factCheck->fill(['published_at' => null, 'reviewed_at' => now()])->save();

        return $this->one($factCheck, 'Klarifikasi ditarik dari halaman publik.');
    }

    public function destroy(FactCheck $factCheck): JsonResponse
    {
        $factCheck->delete();

        return ApiResponse::success(null, 'Data dihapus.');
    }

    public function words(): JsonResponse
    {
        return $this->list(BlockedWord::query()->orderBy('word')->paginate(50), 'Daftar kata terlarang.');
    }

    public function storeWord(BlockedWordRequest $request): JsonResponse
    {
        return ApiResponse::success(BlockedWord::create($request->validated())->refresh(), 'Kata ditambahkan.', [], 201);
    }

    public function updateWord(BlockedWordRequest $request, BlockedWord $blockedWord): JsonResponse
    {
        $blockedWord->update($request->validated());

        return ApiResponse::success($blockedWord, 'Kata diperbarui.');
    }

    public function destroyWord(BlockedWord $blockedWord): JsonResponse
    {
        $blockedWord->delete();

        return ApiResponse::success(null, 'Kata dihapus.');
    }

    public function domains(): JsonResponse
    {
        return $this->list(BlockedDomain::query()->orderBy('domain')->paginate(50), 'Daftar domain terblokir.');
    }

    public function storeDomain(BlockedDomainRequest $request): JsonResponse
    {
        $domain = BlockedDomain::create($request->validated() + ['source' => 'MANUAL']);

        return ApiResponse::success($domain, 'Domain ditambahkan.', [], 201);
    }

    public function updateDomain(BlockedDomainRequest $request, BlockedDomain $blockedDomain): JsonResponse
    {
        $blockedDomain->update($request->validated());

        return ApiResponse::success($blockedDomain, 'Domain diperbarui.');
    }

    public function destroyDomain(BlockedDomain $blockedDomain): JsonResponse
    {
        $blockedDomain->delete();

        return ApiResponse::success(null, 'Domain dihapus.');
    }

    public function moderationLogs(ModerationLogRequest $request): JsonResponse
    {
        $reason = $request->validated()['reason_code'] ?? null;

        $page = ModerationLog::query()
            ->when($reason, fn ($q) => $q->where('reason_code', $reason))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20);

        return $this->list($page, 'Log moderasi.', [
            'reason_codes' => ModerationLog::query()->distinct()->orderBy('reason_code')->pluck('reason_code'),
        ]);
    }

    private function one(FactCheck $factCheck, string $message, int $code = 200): JsonResponse
    {
        return ApiResponse::success($factCheck->makeVisible('reporter_note'), $message, [], $code);
    }

    private function list(LengthAwarePaginator $page, string $message, array $extra = []): JsonResponse
    {
        return ApiResponse::success($page->items(), $message, $this->meta($page) + $extra);
    }

    private function meta(LengthAwarePaginator $page): array
    {
        return ['current_page' => $page->currentPage(), 'last_page' => $page->lastPage(), 'per_page' => $page->perPage(), 'total' => $page->total()];
    }

    private function explanationRequired(string $message): JsonResponse
    {
        return ApiResponse::error($message, ['verdict_explanation' => [$message]], 422);
    }

    private function normalizeUrl(array $data, LinkInspector $links): array
    {
        if (filled($data['source_url'] ?? null) && is_array($parsed = $links->parse($data['source_url']))) {
            $data['source_url'] = $parsed['url'];
        }

        return $data;
    }
}
