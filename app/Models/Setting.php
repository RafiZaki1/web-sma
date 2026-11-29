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

    /**
     * Editable site settings: key => [label, default, input type].
     * Default null = diambil dari config/sekolah.php (lihat configDefaults()).
     */
    public const FIELDS = [
        'principal_name' => ['Nama kepala sekolah', null, 'text'],
        'principal_role' => ['Jabatan kepala sekolah', null, 'text'],
        'principal_photo' => ['Foto kepala sekolah', '/images/kepala-sekolah.webp', 'image'],
        'principal_quote' => ['Kutipan singkat kepala sekolah (beranda)', 'Kami ingin setiap siswa pulang dari Smansa dengan nilai akademik yang matang, karakter yang kuat, dan kepedulian nyata pada lingkungannya.', 'textarea'],
        'principal_message' => ['Sambutan lengkap kepala sekolah (halaman profil, pisahkan paragraf dengan baris kosong)', "Selamat datang di portal resmi SMAN 1 Kota Mojokerto. Kami terus beradaptasi dengan Kurikulum Merdeka, transformasi pembelajaran digital, serta gerakan Sekolah Adiwiyata Nasional.

Kami percaya setiap murid memiliki potensi unik. Melalui pendampingan akademik yang terukur dan beragam wadah ekstrakurikuler aktif, SMAN 1 Kota Mojokerto hadir memastikan setiap anak siap melanjutkan studi ke perguruan tinggi impian.", 'textarea'],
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
        'news_default_image' => ['Gambar default berita impor (URL)', '/images/logo-smansa.png', 'url'],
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
            'address' => \App\Support\Sekolah::alamatLengkap(),
            'office_hours' => $c['kontak']['jam_layanan'],
            'phone_display' => $c['kontak']['telepon'],
            'email' => $c['kontak']['email'],
            'whatsapp_number' => $c['kontak']['whatsapp_link'],
            'whatsapp_display' => $c['kontak']['whatsapp'],
            'instagram_url' => $c['sosial']['instagram'],
            'tiktok_url' => $c['sosial']['tiktok'],
            'youtube_url' => $c['sosial']['youtube'],
            'facebook_url' => $c['sosial']['facebook'],
        ];

        return array_map(fn ($v) => \App\Support\Sekolah::filled($v) ? (string) $v : '', $map);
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
