<?php

namespace App\Services\Moderation;

final class ModerationResult
{
    /**
     * @param  list<array{field: string, code: string, message: string}>  $issues  Hanya temuan yang memblokir.
     */
    public function __construct(
        public readonly array $issues,
        public readonly ?LinkInspection $link,
        public readonly bool $aiFlagged = false,
    ) {}

    public function ok(): bool
    {
        return $this->issues === [];
    }

    /** @return array<string, list<string>> Bentuk "errors" validasi Laravel. */
    public function errors(): array
    {
        $errors = [];
        foreach ($this->issues as $issue) {
            $errors[$issue['field']][] = $issue['message'];
        }

        return $errors;
    }
}
