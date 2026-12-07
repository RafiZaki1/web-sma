<?php

namespace App\Http\Requests\FactCheck;

class ModerationLogRequest extends FactCheckRequest
{
    public function rules(): array
    {
        return [
            'reason_code' => ['nullable', 'string', 'max:40'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
