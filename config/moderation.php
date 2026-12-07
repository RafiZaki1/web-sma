<?php

use App\Services\Moderation\GeminiClient;
use App\Services\Moderation\NullClient;

return [

    /*
    | Google Safe Browsing Lookup API (v4). Tanpa kunci, link ditandai UNVERIFIED.
    | Hanya layanan ini yang dihubungi; link yang dilaporkan tidak pernah dibuka server.
    */
    'safe_browsing' => [
        'key' => env('SAFE_BROWSING_API_KEY'),
        'endpoint' => 'https://safebrowsing.googleapis.com/v4/threatMatches:find',
        'timeout' => 3,
    ],

    /*
    | Pemeriksa AI opsional untuk kolom "catatan". Bawaan "null" (tidak mengirim apa pun).
    | Isi MODERATION_AI_DRIVER=gemini dan GEMINI_API_KEY di .env untuk mengaktifkannya.
    | Kunci hanya boleh ada di .env, jangan pernah ditulis di file yang di-commit.
    */
    'ai' => [
        'driver' => env('MODERATION_AI_DRIVER', 'null'),
        'clients' => [
            'null' => NullClient::class,
            'gemini' => GeminiClient::class,
        ],
        'gemini' => [
            'key' => env('GEMINI_API_KEY'),
            'model' => env('GEMINI_MODEL', 'gemini-flash-lite-latest'),
            'endpoint' => 'https://generativelanguage.googleapis.com/v1beta/models',
        ],
        'timeout' => 4,
        'block_threshold' => 0.85,
        'flag_threshold' => 0.5,
    ],

    // Jeda bagi pengirim yang laporannya berkali-kali ditolak (bukan blokir permanen).
    'cooldown' => [
        'max_blocked' => 5,
        'window_seconds' => 600,
        'pause_seconds' => 600,
    ],

];
