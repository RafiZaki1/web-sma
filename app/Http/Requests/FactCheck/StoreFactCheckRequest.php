<?php

namespace App\Http\Requests\FactCheck;

use App\Enums\FactCheckStatus;
use App\Models\FactCheck;
use Illuminate\Validation\Rule;

class StoreFactCheckRequest extends FactCheckRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'claim' => ['required', 'string', 'max:'.FactCheck::MAX_NOTE_LENGTH],
            'status' => ['required', Rule::enum(FactCheckStatus::class)],
            // Klarifikasi buatan admin langsung tayang, jadi penjelasan wajib ada.
            'verdict_explanation' => ['required', 'string', 'max:10000'],
            'source_url' => ['nullable', 'string', 'max:2048', $this->safeUrl()],
            'kategori' => ['nullable', 'string', Rule::in(array_keys(FactCheck::CATEGORIES))],
        ];
    }
}
