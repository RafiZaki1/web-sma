<?php

namespace App\Http\Requests\FactCheck;

use App\Models\BlockedDomain;
use App\Services\Moderation\LinkInspector;
use Illuminate\Validation\Rule;

class BlockedDomainRequest extends FactCheckRequest
{
    /** Admin boleh menempel URL utuh; yang disimpan hanya nama host-nya. */
    protected function prepareForValidation(): void
    {
        $domain = $this->input('domain');
        if (! is_string($domain) || trim($domain) === '') {
            return;
        }
        $domain = trim($domain);
        $parsed = app(LinkInspector::class)->parse(str_contains($domain, '://') ? $domain : 'https://'.$domain);

        // Isian tak dikenali menjadi "!" agar ditolak aturan regex di bawah.
        $this->merge(['domain' => is_array($parsed) ? preg_replace('/^www\./', '', $parsed['host']) : '!']);
    }

    public function rules(): array
    {
        $id = $this->route('blockedDomain')?->id;
        $presence = $id ? 'sometimes' : 'required';

        return [
            'domain' => [$presence, 'required', 'string', 'max:191', 'regex:/^[a-z0-9_.-]+\.[a-z0-9-]{2,}$/', Rule::unique('blocked_domains', 'domain')->ignore($id)],
            'type' => [$presence, 'required', 'string', Rule::in(BlockedDomain::TYPES)],
            'note' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return ['domain.regex' => 'Isi nama domain yang benar, contoh: situs-penipu.com.'] + parent::messages();
    }
}
