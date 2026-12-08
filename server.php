<?php

/*
 * Router untuk `php artisan serve`. Sama dengan bawaan Laravel, ditambah header cache:
 * tanpa ini browser mengunduh ulang semua gambar setiap kali pindah halaman.
 */
$public = __DIR__.'/public';
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');
$types = [
    'css' => 'text/css', 'js' => 'text/javascript', 'woff2' => 'font/woff2', 'ico' => 'image/x-icon',
    'webp' => 'image/webp', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
    'gif' => 'image/gif', 'svg' => 'image/svg+xml',
];
$type = $types[strtolower(pathinfo($uri, PATHINFO_EXTENSION))] ?? null;

if ($type && ! str_contains($uri, '..') && is_file($public.$uri)) {
    // Nama file build dan upload selalu berubah bila isinya berubah, jadi aman disimpan lama.
    $immutable = preg_match('#^/(build|storage|uploads|fonts)/#', $uri);
    $etag = '"'.filemtime($public.$uri).'-'.filesize($public.$uri).'"';
    header('Cache-Control: public, max-age='.($immutable ? '31536000, immutable' : '86400'));
    header('ETag: '.$etag);
    if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
        http_response_code(304);

        return true;
    }
    header('Content-Type: '.$type);
    header('Content-Length: '.filesize($public.$uri));
    header('X-Content-Type-Options: nosniff');
    readfile($public.$uri);

    return true;
}

if ($uri !== '/' && file_exists($public.$uri)) {
    return false;
}

file_put_contents('php://stdout', '['.date('D M j H:i:s Y')."] {$_SERVER['REMOTE_ADDR']}:{$_SERVER['REMOTE_PORT']} [{$_SERVER['REQUEST_METHOD']}] URI: {$uri}\n");

require_once $public.'/index.php';
