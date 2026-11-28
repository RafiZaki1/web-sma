<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    /** Editable site settings: key => [label, default, input type]. */
    public const FIELDS = [
        'principal_name' => ['Nama kepala sekolah', 'Subandi, S.Pd., M.Pd.', 'text'],
        'principal_role' => ['Jabatan kepala sekolah', 'Kepala SMAN 1 Kota Mojokerto', 'text'],
        'principal_photo' => ['Foto kepala sekolah', '/images/kepala-sekolah.jpg', 'image'],
        'principal_quote' => ['Kutipan singkat kepala sekolah (beranda)', 'Kami ingin setiap siswa pulang dari Smansa dengan nilai akademik yang matang, karakter yang kuat, dan kepedulian nyata pada lingkungannya.', 'textarea'],
        'principal_message' => ['Sambutan lengkap kepala sekolah (halaman profil, pisahkan paragraf dengan baris kosong)', "Selamat datang di portal resmi SMAN 1 Kota Mojokerto. Sebagai salah satu sekolah menengah atas tertua dan rujukan di Kota Mojokerto, kami terus beradaptasi dengan Kurikulum Merdeka, transformasi pembelajaran digital, serta gerakan Sekolah Adiwiyata Nasional.

Kami percaya setiap murid memiliki potensi unik. Melalui pendampingan akademik yang terukur dan beragam wadah ekstrakurikuler aktif, SMAN 1 Kota Mojokerto hadir memastikan setiap anak siap melanjutkan studi ke perguruan tinggi impian.", 'textarea'],
        'active_students' => ['Jumlah siswa aktif', '1.080+', 'text'],
        'certified_teachers' => ['Guru tersertifikasi', '100%', 'text'],
        'ptn_accepted' => ['Siswa lolos PTN (tahun terakhir)', '88', 'text'],
        'extracurricular_count' => ['Jumlah ekstrakurikuler', '18', 'text'],
        'accreditation' => ['Akreditasi', 'A (Unggul)', 'text'],
        'npsn' => ['NPSN', '20534176', 'text'],
        'founded_year' => ['Tahun berdiri', '1960', 'text'],
        'address' => ['Alamat', 'Jl. Irian Jaya No. 1, Kranggan, Kec. Kranggan, Kota Mojokerto, Jawa Timur 61321', 'textarea'],
        'office_hours' => ['Jam pelayanan', 'Senin–Jumat, 07.00–15.00 WIB', 'text'],
        'whatsapp_number' => ['Nomor WhatsApp (format 62…)', '6281330243882', 'text'],
        'whatsapp_display' => ['Nomor WhatsApp (tampilan)', '0813-3024-3882', 'text'],
        'instagram_url' => ['URL Instagram sekolah', '', 'url'],
        'youtube_url' => ['URL YouTube sekolah', '', 'url'],
        'tiktok_url' => ['URL TikTok sekolah', '', 'url'],
        'news_default_image' => ['Gambar default berita impor (URL)', 'https://sman1mojokerto.sch.id/wp-content/uploads/2026/05/2.-Kepala-sekolah-dan-Wakil-Kepala-Sekolah-scaled.jpg', 'url'],
    ];

    public static function values(): array
    {
        $defaults = array_map(fn ($f) => $f[1], self::FIELDS);

        try {
            $stored = Cache::rememberForever('site_settings', fn () => Schema::hasTable('settings')
                ? static::pluck('value', 'key')->all()
                : []);
        } catch (\Throwable) {
            $stored = [];
        }

        return array_merge($defaults, array_filter($stored, fn ($v) => $v !== null && $v !== ''));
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
