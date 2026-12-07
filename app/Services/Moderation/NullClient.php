<?php

namespace App\Services\Moderation;

class NullClient implements ModerationAiClient
{
    public function moderate(string $systemPrompt, string $userPayload, int $timeoutSeconds): ?string
    {
        return null;
    }
}
