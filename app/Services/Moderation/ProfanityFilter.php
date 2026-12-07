<?php

namespace App\Services\Moderation;

use App\Models\BlockedWord;
use Database\Seeders\BlockedWordSeeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ProfanityFilter
{
    private const CACHE_KEY = 'moderation.blocked_words';

    public function __construct(private readonly TextNormalizer $normalizer) {}

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** @return array{term: string, type: string}|null Kata dari daftar yang cocok, bukan potongan teks pengguna. */
    public function match(string $text): ?array
    {
        $normalized = $this->normalizer->normalize($text);
        $haystacks = [$normalized, $this->normalizer->compact($normalized)];

        foreach ($this->words() as $entry) {
            $needle = $this->normalizer->normalize($entry['word']);
            if ($needle === '') {
                continue;
            }
            // Stretched spellings ("anjingg", "kontool") count; a letter run is never shortened.
            $body = preg_replace_callback(
                '/(\p{L})\1*/u',
                fn (array $m) => $m[1].'{'.mb_strlen($m[0]).',}',
                preg_quote($needle, '/'),
            );
            // Batas kata mencegah "asu" cocok dengan "masuk"; akhiran umum tetap tertangkap.
            $pattern = '/(?<![\p{L}\p{N}])'.$body.'(?:nya|lah|mu|ku)?(?![\p{L}\p{N}])/u';

            foreach ($haystacks as $haystack) {
                if (preg_match($pattern, $haystack)) {
                    return ['term' => $entry['word'], 'type' => $entry['type']];
                }
            }
        }

        return null;
    }

    /** @return list<array{word: string, type: string}> */
    private function words(): array
    {
        // The read-only demo database has no word table; the built-in list still applies there.
        if (config('app.read_only') && ! Schema::hasTable('blocked_words')) {
            $builtIn = [];
            foreach (BlockedWordSeeder::WORDS as $type => $words) {
                foreach ($words as $word) {
                    $builtIn[] = ['word' => $word, 'type' => $type];
                }
            }

            return $builtIn;
        }

        return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), fn () => BlockedWord::query()
            ->where('is_active', true)
            ->get(['word', 'type'])
            ->map(fn (BlockedWord $w) => ['word' => $w->word, 'type' => $w->type])
            ->all());
    }
}
