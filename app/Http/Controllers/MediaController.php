<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MediaController extends Controller
{
    /** Rute tanpa sesi: respons tanpa cookie supaya bisa disimpan CDN dan browser. */
    public function __invoke(Request $request, string $path): Response
    {
        $media = Media::findByUrl('/media/'.$path);
        abort_unless($media !== null, 404);

        $response = response(base64_decode($media->data), 200, [
            'Content-Type' => $media->mime,
            'X-Content-Type-Options' => 'nosniff',
            // Nama berkas acak: isi baru selalu mendapat alamat baru, jadi browser boleh menyimpannya lama.
            // CDN hanya 1 jam, supaya foto yang dihapus admin tidak terus bisa dibuka.
            'Cache-Control' => 'public, max-age=31536000, s-maxage=3600, immutable',
        ]);
        $isSafeInline = (str_starts_with($media->mime, 'image/') && ! str_contains(strtolower($media->mime), 'svg'))
            || $media->mime === 'application/pdf';
        if (! $isSafeInline) {
            $response->headers->set('Content-Disposition', 'attachment; filename="'.basename($media->path).'"');
        }
        $response->setEtag(md5($media->path));
        $response->isNotModified($request);

        return $response;
    }
}
