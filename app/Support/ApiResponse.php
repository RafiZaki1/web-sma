<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

/**
 * Bentuk respons API fitur Cek Fakta. Respons gagal tetap memuat "message" dan "errors"
 * seperti format validasi bawaan Laravel.
 */
class ApiResponse
{
    public static function success(mixed $data = null, string $message = 'Berhasil.', array $meta = [], int $code = 200): JsonResponse
    {
        $body = ['success' => true, 'message' => $message, 'data' => $data];
        if ($meta !== []) {
            $body['meta'] = $meta;
        }

        return response()->json($body, $code);
    }

    public static function error(string $message, array $errors = [], int $code = 400): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message, 'errors' => (object) $errors], $code);
    }
}
