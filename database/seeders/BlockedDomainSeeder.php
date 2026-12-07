<?php

namespace Database\Seeders;

use App\Models\BlockedDomain;
use Illuminate\Database\Seeder;

/**
 * Domain awal untuk uji coba. Sengaja memakai akhiran ".example" (dicadangkan, tidak pernah
 * ada di internet); domain sungguhan ditambahkan admin berdasarkan temuan.
 */
class BlockedDomainSeeder extends Seeder
{
    private const DOMAINS = [
        'contoh-judi.example' => 'GAMBLING',
        'contoh-phishing.example' => 'PHISHING',
    ];

    public function run(): void
    {
        foreach (self::DOMAINS as $domain => $type) {
            BlockedDomain::query()->updateOrCreate(
                ['domain' => $domain],
                ['type' => $type, 'source' => 'MANUAL', 'note' => 'Data contoh untuk uji coba'],
            );
        }
    }
}
