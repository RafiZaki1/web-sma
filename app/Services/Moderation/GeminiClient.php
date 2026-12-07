<?php

namespace App\Services\Moderation;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiClient implements ModerationAiClient
{
    /** Reasons Gemini gives when it refuses to read the text itself. */
    private const REFUSALS = ['SAFETY', 'PROHIBITED_CONTENT', 'BLOCKLIST'];

    public function moderate(string $systemPrompt, string $userPayload, int $timeoutSeconds): ?string
    {
        $key = (string) config('moderation.ai.gemini.key');
        if ($key === '') {
            return null;
        }
        $model = (string) config('moderation.ai.gemini.model');

        // Resending an identical note reuses the answer and saves quota.
        // Only a hash of the note is used as the cache key.
        $cacheKey = 'moderation.ai.'.hash('sha256', $model.'|'.$systemPrompt.'|'.$userPayload);
        if (is_string($cached = Cache::get($cacheKey))) {
            return $cached;
        }

        $response = Http::timeout($timeoutSeconds)->connectTimeout($timeoutSeconds)
            // The key goes in a header so it never shows up in logged URLs.
            ->withHeaders(['x-goog-api-key' => $key])
            ->post(rtrim((string) config('moderation.ai.gemini.endpoint'), '/')."/{$model}:generateContent", [
                'systemInstruction' => ['parts' => [['text' => $systemPrompt]]],
                'contents' => [['role' => 'user', 'parts' => [['text' => $userPayload]]]],
                'generationConfig' => ['temperature' => 0, 'responseMimeType' => 'application/json'],
                // A classifier has to read abusive text in order to judge it.
                'safetySettings' => array_map(
                    fn (string $category) => ['category' => $category, 'threshold' => 'BLOCK_NONE'],
                    ['HARM_CATEGORY_HARASSMENT', 'HARM_CATEGORY_HATE_SPEECH', 'HARM_CATEGORY_SEXUALLY_EXPLICIT', 'HARM_CATEGORY_DANGEROUS_CONTENT'],
                ),
            ]);

        if (! $response->successful()) {
            // Status only: the response body may quote the user's text.
            Log::warning('Gemini tidak dapat dipakai.', ['status' => $response->status()]);

            return null;
        }

        $reply = $response->json('candidates.0.content.parts.0.text');

        // A refusal is a verdict, not an outage, so it must not fail open.
        if (in_array($response->json('promptFeedback.blockReason'), self::REFUSALS, true)
            || in_array($response->json('candidates.0.finishReason'), self::REFUSALS, true)) {
            $reply = json_encode(['abusive' => true, 'harassment' => false, 'doxxing' => false, 'confidence' => 1]);
        }

        if (! is_string($reply)) {
            Log::warning('Gemini mengembalikan jawaban kosong.');

            return null;
        }

        Cache::put($cacheKey, $reply, now()->addMinutes(10));

        return $reply;
    }
}
