<?php

namespace App\Services\Moderation;

use App\Enums\LinkRisk;

final class LinkInspection
{
    public function __construct(
        public readonly bool $ok,
        public readonly ?string $reasonCode = null,
        public readonly ?string $message = null,
        public readonly LinkRisk $risk = LinkRisk::UNVERIFIED,
        public readonly ?string $note = null,
        public readonly ?string $normalizedUrl = null,
        public readonly ?string $host = null,
        public readonly ?string $matchedTerm = null,
    ) {}

    public static function rejected(string $reasonCode, string $message, ?string $matchedTerm = null): self
    {
        return new self(false, $reasonCode, $message, LinkRisk::SUSPICIOUS, matchedTerm: $matchedTerm);
    }
}
