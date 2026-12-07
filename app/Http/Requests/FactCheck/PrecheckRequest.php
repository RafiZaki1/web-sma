<?php

namespace App\Http\Requests\FactCheck;

use App\Models\FactCheck;

class PrecheckRequest extends FactCheckRequest
{
    public function rules(): array
    {
        return [
            // Boleh kosong: pengguna bisa mengetik catatan sebelum mengisi link.
            'link' => ['nullable', 'string', 'max:2048'],
            'catatan' => ['nullable', 'string', 'max:'.FactCheck::MAX_NOTE_LENGTH],
        ];
    }
}
