<?php

namespace App\Http\Requests\FactCheck;

use App\Http\Requests\PublicFormRequest;
use App\Models\FactCheck;
use Illuminate\Validation\Rule;

/** Mengikuti formulir publik lain: honeypot dan nonaktif di mode prototipe/baca-saja. */
class ReportRequest extends PublicFormRequest
{
    public function rules(): array
    {
        return [
            'link' => ['nullable', 'string', 'max:2048'],
            'kategori' => ['required', 'string', Rule::in(array_keys(FactCheck::CATEGORIES))],
            'catatan' => ['nullable', 'required_without:link', 'string', 'max:'.FactCheck::MAX_NOTE_LENGTH],
        ] + $this->honeypot();
    }

    public function messages(): array
    {
        return [
            'string' => ':attribute harus berupa teks.',
            'catatan.required_without' => 'Isi link atau tulis catatan, salah satu sudah cukup.',
        ] + parent::messages();
    }

    public function attributes(): array
    {
        return ['link' => 'Link', 'kategori' => 'Kategori', 'catatan' => 'Catatan'];
    }
}
