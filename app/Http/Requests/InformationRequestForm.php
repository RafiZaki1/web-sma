<?php

namespace App\Http\Requests;

class InformationRequestForm extends PublicFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'nik' => ['nullable', 'digits:16'],
            'email' => ['nullable', 'required_without:whatsapp', 'email', 'max:150'],
            'whatsapp' => ['nullable', 'required_without:email', 'regex:/^[0-9+\-\s]{8,30}$/'],
            'details' => ['required', 'string', 'max:3000'],
            'purpose' => ['required', 'string', 'max:1000'],
        ] + $this->honeypot();
    }

    public function attributes(): array
    {
        return ['name' => 'Nama', 'nik' => 'NIK', 'email' => 'Email', 'whatsapp' => 'Nomor WhatsApp', 'details' => 'Rincian informasi', 'purpose' => 'Tujuan penggunaan'];
    }
}
