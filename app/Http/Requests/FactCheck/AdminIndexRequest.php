<?php

namespace App\Http\Requests\FactCheck;

use App\Enums\FactCheckSource;
use App\Enums\FactCheckStatus;
use Illuminate\Validation\Rule;

class AdminIndexRequest extends FactCheckRequest
{
    public function rules(): array
    {
        return [
            'state' => ['nullable', 'string', Rule::in(['pending', 'published', 'all'])],
            'status' => ['nullable', Rule::enum(FactCheckStatus::class)],
            'source' => ['nullable', Rule::enum(FactCheckSource::class)],
            'search' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
