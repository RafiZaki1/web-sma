<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Dasar formulir publik: honeypot "website" harus kosong (bot cenderung mengisi
 * semua kolom). CSRF dan rate limit ditangani middleware di routes/web.php.
 */
abstract class PublicFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function honeypot(): array
    {
        return ['website' => ['prohibited']];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'email' => 'Format email belum benar, mis. nama@contoh.com.',
            'in' => 'Pilihan :attribute tidak valid.',
            'digits' => ':attribute harus :digits digit angka.',
            'integer' => ':attribute harus berupa angka.',
            'between' => ':attribute harus antara :min dan :max.',
            'image' => 'Lampiran harus berupa foto (JPG, PNG, atau WebP).',
            'uploaded' => 'Lampiran gagal diunggah. Pastikan ukurannya di bawah 3 MB.',
            'required_without' => 'Isi minimal email atau nomor WhatsApp.',
            'website.prohibited' => 'Formulir tidak dapat diproses.',
            'regex' => 'Format :attribute belum benar.',
        ];
    }
}
