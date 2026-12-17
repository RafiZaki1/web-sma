<?php

namespace App\Models;

use App\Support\Sekolah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    /**
     * Editable site settings: key => [label, default, input type].
     * Default null = diambil dari config/sekolah.php (lihat configDefaults()).
     */
    public const FIELDS = [
        'service_elearning' => ['E-Learning', '1', 'switch'],
        'service_cbt' => ['Ujian CBT', '1', 'switch'],
        'service_konseling' => ['Konseling BK', '1', 'switch'],
        'show_kalender' => ['Kalender akademik', '1', 'switch'],
        'show_unduhan' => ['Unduhan', '1', 'switch'],
        'show_kelulusan' => ['Cek kelulusan sekolah', '0', 'switch'],
        'kelulusan_show_print' => ['Tombol Cetak Kartu Kelulusan', '1', 'switch'],
        'show_ppid' => ['Halaman PPID & Informasi Publik', '0', 'switch'],
        'guru_zoom_enabled' => ['Kaca pembesar kartu Guru & Tendik', '1', 'switch'],
        'kelulusan_title' => ['Judul cek kelulusan', 'Cek Kelulusan Siswa', 'text'],
        'kelulusan_year' => ['Tahun ajaran kelulusan', '2025/2026', 'text'],
        'kelulusan_open_at' => ['Jadwal buka cek kelulusan', '', 'text'],
        'kelulusan_external_url' => ['Link halaman cek kelulusan eksternal', '', 'url'],
        'kelulusan_note' => ['Catatan cek kelulusan', 'Masukkan nama lengkap dan NIS Anda untuk melihat status kelulusan resmi dari sekolah.', 'textarea'],
        'header_title' => ['Nama sekolah di header', 'SMAN 1 Kota Mojokerto', 'text'],
        'header_subtitle' => ['Tulisan kecil di bawah nama (header)', 'Sekolah Adiwiyata Nasional', 'text'],
        'principal_name' => ['Nama kepala sekolah', null, 'text'],
        'principal_role' => ['Jabatan kepala sekolah', null, 'text'],
        'principal_photo' => ['Foto kepala sekolah', '/images/kepala-sekolah.webp', 'image'],
        'principal_quote' => ['Kutipan singkat kepala sekolah (beranda)', '', 'textarea'],
        'principal_message' => ['Sambutan lengkap kepala sekolah (halaman profil, pisahkan paragraf dengan baris kosong)', '', 'textarea'],
        'accreditation' => ['Akreditasi', null, 'text'],
        'npsn' => ['NPSN', null, 'text'],
        'founded_year' => ['Tahun berdiri', null, 'text'],
        'address' => ['Alamat', null, 'textarea'],
        'office_hours' => ['Jam pelayanan', null, 'text'],
        'phone_display' => ['Telepon kantor TU (tampilan)', null, 'text'],
        'email' => ['Email sekolah', null, 'text'],
        'whatsapp_number' => ['Nomor WhatsApp (format 62…)', null, 'text'],
        'whatsapp_display' => ['Nomor WhatsApp (tampilan)', null, 'text'],
        'instagram_url' => ['URL Instagram sekolah', null, 'url'],
        'tiktok_url' => ['URL TikTok sekolah', null, 'url'],
        'youtube_url' => ['URL YouTube sekolah', null, 'url'],
        'facebook_url' => ['URL Facebook sekolah', null, 'url'],
        'spmb_portal_url' => ['SPMB: Portal Resmi SPMB Jatim', 'https://spmbjatim.net/', 'url'],
        'spmb_daftar_url' => ['SPMB: Link Pendaftaran & Pengambilan PIN', 'https://spmbjatim.net/', 'url'],
        'spmb_juknis_url' => ['SPMB: Link Juknis & Ketentuan Resmi', 'https://spmbjatim.net/', 'url'],
        'spmb_dindik_url' => ['SPMB: Portal Dinas Pendidikan Prov. Jawa Timur', 'https://dindik.jatimprov.go.id/', 'url'],
        'spmb_tahun' => ['SPMB: Tahun pendaftaran', '', 'text'],
        'spmb_tahun_ajaran' => ['SPMB: Tahun ajaran', '', 'text'],
        'spmb_daya_tampung' => ['SPMB: Daya tampung siswa', '', 'text'],
        'spmb_rombel' => ['SPMB: Jumlah rombel', '', 'text'],
        'spmb_daya_tampung_tahun' => ['SPMB: Tahun acuan daya tampung', '', 'text'],
        'spmb_status_jadwal' => ['SPMB: Label status jadwal', '', 'text'],
        'spmb_catatan_kuota' => ['SPMB: Catatan kuota', '', 'textarea'],
        'spmb_jadwal_lines' => ['SPMB: Timeline jadwal', '', 'textarea'],
        'spmb_alur_lines' => ['SPMB: Alur pendaftaran', '', 'textarea'],
        'hero_title' => ['Beranda: Judul utama hero', 'Smansa pasti bisa.', 'text'],
        'hero_subtitle' => ['Beranda: Deskripsi hero', 'Sekolah menengah atas negeri di tengah Kota Mojokerto yang menyiapkan siswanya menembus perguruan tinggi, unggul berprestasi, dan peduli lingkungan.', 'textarea'],
        'hero_stamp_show' => ['Beranda: Tampilkan stempel SPMB', '1', 'switch'],
        'hero_stamp_top' => ['Beranda: Teks atas stempel', 'Pendaftaran', 'text'],
        'hero_stamp_main' => ['Beranda: Teks tengah stempel', '', 'text'],
        'hero_stamp_bottom' => ['Beranda: Teks bawah stempel', 'segera dibuka', 'text'],
        'hero_stamp_links_json' => ['Beranda: Daftar link stempel Hero', '', 'textarea'],
        'home_video_enabled' => ['Beranda: Tampilkan video profil sekolah', '1', 'switch'],
        'home_video_badge' => ['Beranda: Label badge video profil', 'Video Profil Sekolah', 'text'],
        'home_video_title' => ['Beranda: Judul video profil', 'Mengenal Lebih Dekat Profil SMAN 1 Kota Mojokerto', 'text'],
        'home_video_description' => ['Beranda: Deskripsi video profil', 'Tonton video profil SMA Negeri 1 Kota Mojokerto untuk melihat secara langsung suasana belajar, fasilitas unggulan, prestasi siswa, serta budaya Sekolah Adiwiyata Nasional yang inspiratif.', 'textarea'],
        'home_video_url' => ['Beranda: URL video YouTube profil sekolah', 'https://youtu.be/nMkRdiLYahs', 'url'],
        'home_video_channel' => ['Beranda: Nama channel YouTube', 'Official YouTube SMAN 1 Kota Mojokerto', 'text'],
        'home_video_caption' => ['Beranda: Keterangan bawah channel', 'Tonton di YouTube · Resolusi HD', 'text'],
        'home_stats_json' => ['Beranda: Data statistik sekolah', '', 'textarea'],
        'elearning_url' => ['Layanan: URL E-Learning / LMS', '', 'url'],
        'cbt_url' => ['Layanan: URL Portal Ujian CBT', '', 'url'],
        'ppid_dindik_url' => ['Layanan: URL PPID Dinas Pendidikan Jatim', '', 'url'],
        'profil_visi' => ['Profil: Visi sekolah', '', 'textarea'],
        'profil_misi' => ['Profil: Misi sekolah', '', 'textarea'],
        'principal_verified' => ['Profil: Sambutan kepala sekolah resmi', '0', 'switch'],
        'alumni_highlight' => ['Alumni: Sorotan layanan ijazah', '', 'textarea'],
        'news_default_image' => ['Gambar default berita impor', '/images/logo-smansa.png', 'image'],
    ];

    /** Isi halaman admin "Tampil / Sembunyikan": kelompok => [kunci switch => apa yang ikut tersembunyi]. */
    public const VISIBILITY = [
        'Layanan digital' => [
            'service_elearning' => 'Kotak di beranda, kartu di halaman Kurikulum, serta tautannya di footer dan pencarian.',
            'service_cbt' => 'Kotak di beranda, kartu di halaman Kurikulum, serta tautannya di footer dan pencarian.',
            'service_konseling' => 'Kartu di halaman Kesiswaan.',
        ],
        'Kotak lain di beranda' => [
            'show_kalender' => 'Hanya kotaknya di beranda. Kalender tetap ada di halaman Pengumuman.',
            'show_unduhan' => 'Hanya kotaknya di beranda. Daftar unduhan tetap ada di halaman Kurikulum.',
        ],
        'Halaman Pengumuman' => [
            'show_kelulusan' => 'Menampilkan atau menyembunyikan fitur Cek Kelulusan Siswa di halaman Pengumuman.',
            'kelulusan_show_print' => 'Menampilkan atau menyembunyikan tombol Cetak Kartu pada hasil cek kelulusan siswa.',
        ],
        'Layanan Publik' => [
            'show_ppid' => 'Menampilkan atau menyembunyikan halaman PPID & Informasi Publik di menu Informasi, footer, pencarian, dan layanan terkait.',
        ],
        'Halaman Guru & Tendik' => [
            'guru_zoom_enabled' => 'Menampilkan atau menyembunyikan tombol kaca pembesar (perbesar kartu) pada setiap kartu Guru & Tendik.',
        ],
    ];

    /** Nilai bawaan dari config/sekolah.php. Placeholder [[ISI]] dikosongkan. */
    private static function configDefaults(): array
    {
        $c = config('sekolah');
        $map = [
            'principal_name' => $c['kepala_sekolah']['nama'],
            'principal_role' => $c['kepala_sekolah']['jabatan'],
            'accreditation' => $c['identitas']['akreditasi'],
            'npsn' => $c['identitas']['npsn'],
            'founded_year' => $c['identitas']['tahun_berdiri'],
            'address' => Sekolah::alamatLengkap(),
            'office_hours' => $c['kontak']['jam_layanan'],
            'phone_display' => $c['kontak']['telepon'],
            'email' => $c['kontak']['email'],
            'whatsapp_number' => $c['whatsapp']['nomor'] ?? $c['kontak']['whatsapp_link'],
            'whatsapp_display' => $c['kontak']['whatsapp'],
            'instagram_url' => $c['sosial']['instagram'],
            'tiktok_url' => $c['sosial']['tiktok'],
            'youtube_url' => $c['sosial']['youtube'],
            'facebook_url' => $c['sosial']['facebook'],
        ];

        return array_map(fn ($v) => Sekolah::filled($v) ? (string) $v : '', $map);
    }

    public static function values(): array
    {
        $defaults = array_merge(
            array_map(fn ($f) => (string) $f[1], self::FIELDS),
            self::configDefaults()
        );

        try {
            $stored = Cache::rememberForever('site_settings', fn () => Schema::hasTable('settings')
                ? static::pluck('value', 'key')->all()
                : []);
        } catch (\Throwable) {
            $stored = [];
        }

        return array_merge($defaults, array_filter($stored, fn ($v) => $v !== null && $v !== ''));
    }

    /** Layanan di beranda & halaman Akademik yang dinyalakan admin. */
    public static function services(): array
    {
        $values = self::values();

        return [
            'elearning' => $values['service_elearning'] !== '0',
            'cbt' => $values['service_cbt'] !== '0',
            'konseling' => $values['service_konseling'] !== '0',
        ];
    }

    /** Apakah halaman PPID & Informasi Publik sedang diaktifkan oleh admin. */
    public static function ppidEnabled(): bool
    {
        return self::get('show_ppid') === '1';
    }

    /** Apakah tombol kaca pembesar pada kartu Guru & Tendik sedang aktif. */
    public static function guruZoomEnabled(): bool
    {
        return self::get('guru_zoom_enabled') !== '0';
    }

    public static function get(string $key): ?string
    {
        return self::values()[$key] ?? null;
    }

    public static function saveMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('site_settings');
    }
}
