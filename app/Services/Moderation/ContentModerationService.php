<?php

namespace App\Services\Moderation;

use App\Enums\LinkRisk;
use App\Models\ModerationLog;

class ContentModerationService
{
    public function __construct(
        private readonly ProfanityFilter $profanity,
        private readonly PiiDetector $pii,
        private readonly LinkInspector $links,
        private readonly AiModerator $ai,
    ) {}

    /**
     * Urutan: kata terlarang (termasuk normalisasi) -> data pribadi -> link -> AI.
     * Pesan untuk pengguna tidak pernah menyebut kata yang cocok.
     *
     * @param  bool  $persist  false untuk precheck: tidak menulis apa pun ke database.
     * @param  bool  $external  false skips every service with a quota (AI, Safe Browsing).
     */
    public function check(?string $catatan, string $link, bool $persist = true, ?string $ipHash = null, string $context = 'fact_check_report', bool $external = true): ModerationResult
    {
        $issues = [];
        $logs = [];
        $catatan = trim((string) $catatan);
        $inspection = null;
        $aiFlagged = false;

        $block = function (string $field, string $code, string $message, ?string $term = null) use (&$issues, &$logs) {
            $issues[] = ['field' => $field, 'code' => $code, 'message' => $message];
            $logs[] = ['field' => $field, 'verdict' => 'BLOCKED', 'reason_code' => $code, 'matched_term' => $term];
        };

        if ($catatan !== '') {
            if ($hit = $this->profanity->match($catatan)) {
                $code = match ($hit['type']) {
                    'PROFANITY' => 'PROFANITY',
                    'HARASSMENT' => 'HARASSMENT',
                    default => 'BLOCKED_WORD',
                };
                $block('catatan', $code, 'Catatan memuat kata yang kurang pantas. Mohon tulis ulang dengan bahasa yang sopan.', $hit['term']);
            }

            // matched_term hanya berisi jenisnya; nomornya sendiri tidak boleh tersimpan.
            if ($type = $this->pii->detect($catatan)) {
                $type === 'nik'
                    ? $block('catatan', 'PII_NIK', 'Mohon hapus nomor identitas (NIK) dari catatan demi melindungi data pribadi.', 'nik')
                    : $block('catatan', 'PII_PHONE', 'Mohon hapus nomor telepon dari catatan demi melindungi data pribadi.', 'phone');
            }
        }

        if (trim($link) !== '') {
            $inspection = $this->links->inspect($link, $persist, $external);
            if (! $inspection->ok) {
                $block('link', $inspection->reasonCode, $inspection->message, $inspection->matchedTerm);
            } elseif ($inspection->risk === LinkRisk::SUSPICIOUS) {
                $logs[] = ['field' => 'link', 'verdict' => 'FLAGGED', 'reason_code' => 'LINK_SUSPICIOUS', 'matched_term' => $inspection->matchedTerm];
            }
        }

        // A submission that local rules already reject must not spend AI quota.
        if ($external && $catatan !== '' && $issues === []) {
            if ($review = $this->ai->review($catatan)) {
                $terms = implode(',', $review['categories']);
                if ($review['verdict'] === 'BLOCKED') {
                    $block('catatan', 'AI_MODERATION', 'Catatan terbaca menyerang atau membuka data orang lain. Mohon tulis ulang secara netral.', $terms);
                } else {
                    $aiFlagged = true;
                    $logs[] = ['field' => 'catatan', 'verdict' => 'FLAGGED', 'reason_code' => 'AI_REVIEW', 'matched_term' => $terms];
                }
            }
        }

        if ($persist) {
            foreach ($logs as $log) {
                $log['matched_term'] = $log['matched_term'] !== null ? mb_substr($log['matched_term'], 0, 191) : null;
                ModerationLog::create($log + ['context' => $context, 'ip_hash' => $ipHash]);
            }
        }

        return new ModerationResult($issues, $inspection, $aiFlagged);
    }
}
