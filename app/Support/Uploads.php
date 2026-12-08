<?php

namespace App\Support;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Admin image uploads, stored on the "public" disk by default (storage/app/public,
 * served via `php artisan storage:link`). Set UPLOAD_DISK=s3 to use object storage instead,
 * or UPLOAD_DISK=database to keep files in the database (default for the online site on Vercel).
 */
class Uploads
{
    /** Sisi terpanjang foto yang disimpan; cukup tajam untuk layar lebar. */
    private const MAX_SIDE = 1600;

    public static function disk(): string
    {
        return (string) config('filesystems.uploads', 'public');
    }

    /** On Vercel the local disk lives in /tmp and is wiped, so uploads need the database or S3 there. */
    public static function enabled(): bool
    {
        if (self::disk() === 'database') {
            return rescue(fn () => Schema::hasTable('media'), false, false);
        }

        return ! getenv('VERCEL') || self::disk() !== 'public';
    }

    /** Batas satu berkas yang dikirim lewat browser ke penyimpanan database (Vercel menolak di atas 4,5 MB). */
    public static function maxDatabaseBytes(): int
    {
        return (int) min(UploadedFile::getMaxFilesize(), 4 * 1024 * 1024);
    }

    public static function store(UploadedFile $file, string $dir): string
    {
        if (self::disk() === 'database') {
            return self::putInDatabase($dir, $file->extension() ?: 'bin', (string) $file->getMimeType(), (string) $file->getContent());
        }

        $disk = Storage::disk(self::disk());
        $path = $file->store($dir, self::disk() === 'public' ? 'public' : ['disk' => self::disk(), 'visibility' => 'public']);

        return $disk->url($path);
    }

    /** Foto dikecilkan dan diubah ke WebP agar halaman tetap ringan walau fotonya banyak. */
    public static function storeImage(UploadedFile $file, string $dir): string
    {
        $data = self::optimize($file->getRealPath());
        if ($data === null) {
            return self::store($file, $dir);
        }
        if (self::disk() === 'database') {
            return self::putInDatabase($dir, 'webp', 'image/webp', $data);
        }

        $disk = Storage::disk(self::disk());
        $path = $dir.'/'.Str::random(40).'.webp';
        $disk->put($path, $data, 'public');

        return $disk->url($path);
    }

    private static function putInDatabase(string $dir, string $extension, string $mime, string $data): string
    {
        $path = $dir.'/'.Str::random(40).'.'.$extension;
        Media::create(['path' => $path, 'mime' => $mime, 'size' => strlen($data), 'data' => base64_encode($data)]);

        return '/media/'.$path;
    }

    /** Null = simpan apa adanya (GIF, gambar sangat besar, atau GD tidak tersedia). */
    private static function optimize(string $source): ?string
    {
        $info = function_exists('imagewebp') ? @getimagesize($source) : false;
        if (! $info || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true) || $info[0] * $info[1] > 40_000_000) {
            return null;
        }

        // Foto tegak dari HP disimpan miring dengan tanda EXIF; tanpa pembaca EXIF jangan diubah.
        $orientation = 1;
        if ($info[2] === IMAGETYPE_JPEG) {
            if (! function_exists('exif_read_data')) {
                return null;
            }
            $orientation = (int) (@exif_read_data($source)['Orientation'] ?? 1);
        }

        $limit = ini_parse_quantity((string) ini_get('memory_limit'));
        if ($limit > 0 && $limit < 512 * 1024 * 1024) {
            ini_set('memory_limit', '512M');
        }

        $image = @imagecreatefromstring((string) file_get_contents($source));
        if (! $image) {
            return null;
        }
        imagepalettetotruecolor($image);

        $scale = self::MAX_SIDE / max(imagesx($image), imagesy($image));
        if ($scale < 1) {
            $image = imagescale($image, (int) round(imagesx($image) * $scale));
        }
        if ($angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0) {
            $image = imagerotate($image, $angle, 0);
        }
        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();
        $saved = imagewebp($image, null, 82);
        $data = (string) ob_get_clean();

        return $saved && $data !== '' ? $data : null;
    }

    public static function delete(?string $url): void
    {
        if (! $url) {
            return;
        }
        if (str_starts_with($url, '/media/')) {
            Media::findByUrl($url, ['id'])?->delete();

            return;
        }

        if (str_starts_with($url, '/storage/')) {
            Storage::disk('public')->delete(Str::after($url, '/storage/'));

            return;
        }
        // "database" bukan disk Laravel; alamat lain (folder public, situs lain) memang tidak dihapus.
        if (self::disk() === 'database') {
            return;
        }

        $disk = Storage::disk(self::disk());
        $base = rtrim($disk->url(''), '/').'/';

        if (str_starts_with($url, $base)) {
            $disk->delete(Str::after($url, $base));
        }
    }
}
