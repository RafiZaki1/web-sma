<?php

namespace App\Http\Requests\FactCheck;

use App\Enums\FactCheckStatus;
use App\Models\FactCheck;
use Illuminate\Validation\Rule;

class UpdateFactCheckRequest extends FactCheckRequest
{
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:200'],
            'claim' => ['sometimes', 'required', 'string', 'max:'.FactCheck::MAX_NOTE_LENGTH],
            'status' => ['sometimes', 'required', Rule::enum(FactCheckStatus::class)],
            'verdict_explanation' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'source_url' => ['sometimes', 'nullable', 'string', 'max:2048', $this->safeUrl()],
            'kategori' => ['sometimes', 'nullable', 'string', Rule::in(array_keys(FactCheck::CATEGORIES))],
        ];
    }
}
