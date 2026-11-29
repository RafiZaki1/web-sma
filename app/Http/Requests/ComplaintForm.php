<?php

namespace App\Http\Requests;

use App\Models\Complaint;

class ComplaintForm extends PublicFormRequest
{
    public function rules(): array
    {
        return [
            'category' => ['required', 'in:'.implode(',', array_keys(Complaint::CATEGORIES))],
            'body' => ['required', 'string', 'min:10', 'max:5000'],
            'attachment' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_anonymous' => ['nullable', 'boolean'],
            'name' => ['nullable', 'string', 'max:120'],
            'contact' => ['nullable', 'string', 'max:150'],
        ] + $this->honeypot();
    }

    public function attributes(): array
    {
        return ['category' => 'Kategori', 'body' => 'Isi aduan', 'attachment' => 'Lampiran', 'name' => 'Nama', 'contact' => 'Kontak'];
    }

    public function messages(): array
    {
        return ['body.min' => 'Isi aduan minimal :min karakter agar bisa ditindaklanjuti.'] + parent::messages();
    }
}
