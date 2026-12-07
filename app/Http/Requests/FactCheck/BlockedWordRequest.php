<?php

namespace App\Http\Requests\FactCheck;

use App\Models\BlockedWord;
use Illuminate\Validation\Rule;

class BlockedWordRequest extends FactCheckRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('word'))) {
            $this->merge(['word' => trim(mb_strtolower($this->input('word')))]);
        }
    }

    public function rules(): array
    {
        $id = $this->route('blockedWord')?->id;
        $presence = $id ? 'sometimes' : 'required';

        return [
            // Minimal 2 karakter: satu huruf akan memblokir hampir semua catatan.
            'word' => [$presence, 'required', 'string', 'min:2', 'max:100', 'regex:/\p{L}/u', Rule::unique('blocked_words', 'word')->ignore($id)],
            'type' => [$presence, 'required', 'string', Rule::in(BlockedWord::TYPES)],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return ['word.regex' => 'Kata harus mengandung huruf.'] + parent::messages();
    }
}
