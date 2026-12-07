<?php

namespace App\Http\Requests\FactCheck;

use App\Services\Moderation\LinkInspector;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

/** Dasar request Cek Fakta: pesan validasi berbahasa Indonesia. */
abstract class FactCheckRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Akses admin dijaga middleware "auth" di routes/api.php.
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka.',
            'boolean' => ':attribute harus bernilai ya atau tidak.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute maksimal :max karakter.',
            'in' => 'Pilihan :attribute tidak valid.',
            'enum' => 'Pilihan :attribute tidak valid.',
            'unique' => ':attribute sudah ada di daftar.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'Judul',
            'claim' => 'Klaim',
            'status' => 'Status',
            'verdict_explanation' => 'Penjelasan',
            'source_url' => 'Link sumber',
            'kategori' => 'Kategori',
            'catatan' => 'Catatan',
            'link' => 'Link',
            'search' => 'Kata pencarian',
            'page' => 'Halaman',
            'state' => 'Status tayang',
            'source' => 'Asal data',
            'word' => 'Kata',
            'type' => 'Jenis',
            'is_active' => 'Status aktif',
            'domain' => 'Domain',
            'note' => 'Keterangan',
            'reason_code' => 'Kode alasan',
        ];
    }

    /** Hanya http/https dengan nama domain publik: link ini tampil sebagai tautan di halaman publik. */
    protected function safeUrl(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) {
            $parsed = app(LinkInspector::class)->parse((string) $value);
            if (! is_array($parsed)) {
                $fail($parsed->message);
            }
        };
    }
}
