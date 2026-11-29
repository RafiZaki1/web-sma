<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Admin image uploads, stored on the "public" disk by default (storage/app/public,
 * served via `php artisan storage:link`). Set UPLOAD_DISK=s3 to use object storage instead.
 */
class Uploads
{
    public static function disk(): string
    {
        return (string) config('filesystems.uploads', 'public');
    }

    /** On Vercel the local disk lives in /tmp and is wiped, so uploads need S3-compatible storage there. */
    public static function enabled(): bool
    {
        return ! getenv('VERCEL') || self::disk() !== 'public';
    }

    public static function store(UploadedFile $file, string $dir): string
    {
        $disk = Storage::disk(self::disk());
        $path = $file->store($dir, self::disk() === 'public' ? 'public' : ['disk' => self::disk(), 'visibility' => 'public']);

        return $disk->url($path);
    }

    public static function delete(?string $url): void
    {
        if (! $url) {
            return;
        }

        $disk = Storage::disk(self::disk());
        $base = rtrim($disk->url(''), '/').'/';

        if (str_starts_with($url, $base)) {
            $disk->delete(Str::after($url, $base));
        } elseif (str_starts_with($url, '/storage/')) {
            Storage::disk('public')->delete(Str::after($url, '/storage/'));
        }
    }
}
