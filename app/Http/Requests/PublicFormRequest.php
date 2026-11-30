<?php

namespace App\Http\Requests;

use App\Support\Sekolah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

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

    protected function prepareForValidation(): void
    {
        if (Sekolah::formsDisabled()) {
            $msg = Sekolah::isPrototype()
                ? 'Mode prototipe: formulir tidak aktif dan tidak menyimpan laporan. Silakan kunjungi situs resmi sekolah di '.Sekolah::officialSiteUrl()
                : 'Formulir online sedang tidak aktif. Silakan hubungi sekolah lewat WhatsApp atau datang langsung ke kantor TU.';

            throw ValidationException::withMessages(['form' => $msg]);
        }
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
