<?php

namespace App\Services\Moderation;

interface ModerationAiClient
{
    /**
     * @param  string  $systemPrompt  Instruksi tetap, tidak pernah berisi teks pengguna.
     * @param  string  $userPayload  JSON berisi teks pengguna; dikirim sebagai pesan "user" terpisah.
     * @return string|null JSON mentah dari model, atau null bila pemeriksaan AI tidak aktif.
     */
    public function moderate(string $systemPrompt, string $userPayload, int $timeoutSeconds): ?string;
}
