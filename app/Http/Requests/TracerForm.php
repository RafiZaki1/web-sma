<?php

namespace App\Http\Requests;

use App\Models\TracerResponse;

class TracerForm extends PublicFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'graduation_year' => ['required', 'integer', 'between:1983,'.(now()->year)],
            'status' => ['required', 'in:'.implode(',', TracerResponse::STATUSES)],
            'institution' => ['nullable', 'string', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'contactable' => ['nullable', 'boolean'],
            'contact' => ['nullable', 'required_if:contactable,1', 'string', 'max:150'],
            'testimonial' => ['nullable', 'string', 'max:1000'],
        ] + $this->honeypot();
    }

    public function attributes(): array
    {
        return ['name' => 'Nama', 'graduation_year' => 'Tahun lulus', 'status' => 'Status saat ini', 'institution' => 'Institusi/tempat kerja', 'city' => 'Kota', 'contact' => 'Kontak', 'testimonial' => 'Testimoni'];
    }

    public function messages(): array
    {
        return ['contact.required_if' => 'Isi kontak bila bersedia dihubungi.'] + parent::messages();
    }
}
