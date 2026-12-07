<?php

namespace App\Http\Requests\FactCheck;

use App\Enums\FactCheckStatus;
use Illuminate\Validation\Rule;

class PublicIndexRequest extends FactCheckRequest
{
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum(FactCheckStatus::class)],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
