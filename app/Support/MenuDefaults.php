<?php

namespace App\Support;

class MenuDefaults
{
    /** Susunan awal: [nama, tujuan, submenu atau tampilan]. */
    public const ITEMS = [
        ['Beranda', 'home'],
        ['Profil', 'profil', [
            ['Sejarah', 'profil#sejarah'],
            ['Visi & Misi', 'profil#visi-misi'],
            ['Struktur Organisasi', 'profil#struktur'],
            ['Sarana Prasarana', 'sarpras'],
            ['Data Pendidik', 'guru'],
            ['Data Kependidikan', 'guru#tendik'],
        ]],
        ['Prestasi', 'prestasi', [
            ['Akademik', 'prestasi#akademik'],
            ['Non Akademik', 'prestasi#non-akademik'],
        ]],
        ['Pengumuman', 'pengumuman'],
        ['Berita', 'berita.index', [
            ['Berita Sekolah', 'berita.index'],
            ['Cek Fakta & Lapor Hoaks', 'cek-fakta'],
        ]],
        ['Program', 'akademik', [
            ['Kurikulum', 'akademik'],
            ['Kesiswaan', 'kesiswaan'],
            ['Humas', 'humas'],
            ['Administrasi', 'administrasi'],
        ]],
        ['Ekstrakurikuler', 'ekskul'],
        ['Informasi', 'kontak', [
            ['FAQ (Tanya Jawab)', 'faq'],
            ['Kotak Pertanyaan', 'kotak-pertanyaan'],
            ['Kontak & Denah 2D', 'kontak'],
            ['PPID & Informasi Publik', 'ppid'],
            ['Pengaduan & Aspirasi', 'pengaduan'],
            ['Layanan Alumni', 'alumni'],
        ]],
    ];

    /** Baris datar siap simpan; dipakai migrasi dan sebagai cadangan bila tabel belum ada. */
    public static function rows(): array
    {
        $rows = [];
        $id = 0;
        $row = function (?int $parent, string $label, string $page, string $visibility, int $order) use (&$rows, &$id) {
            $rows[] = ['id' => ++$id, 'parent_id' => $parent, 'label' => $label, 'page' => $page, 'url' => null,
                'news_category' => null, 'visibility' => $visibility, 'sort_order' => $order];

            return $id;
        };

        foreach (self::ITEMS as $i => $top) {
            $parent = $row(null, $top[0], $top[1], 'semua', ($i + 1) * 10);
            foreach ($top[2] ?? [] as $j => $child) {
                $row($parent, $child[0], $child[1], $child[2] ?? 'semua', ($j + 1) * 10);
            }
        }

        return $rows;
    }
}
