<?php

namespace App\Console\Commands;

use App\Models\News;
use App\Models\Setting;
use App\Support\HtmlSanitizer;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use SimpleXMLElement;

class ImportNews extends Command
{
    protected $signature = 'news:import {--dry-run : Tampilkan berita yang akan diimpor tanpa menyimpan}';
    protected $description = 'Ambil berita terbaru SMAN 1 Kota Mojokerto dari situs sekolah dan media online';

    public function handle(): int
    {
        $added = 0;

        foreach (config('news_import.feeds') as $feed) {
            try {
                $xml = $this->fetch($feed['url']);
            } catch (\Throwable $e) {
                $this->warn("{$feed['name']}: gagal diambil ({$e->getMessage()})");
                Log::warning('news:import feed failed', ['feed' => $feed['name'], 'error' => $e->getMessage()]);
                continue;
            }

            foreach ($xml->channel->item ?? [] as $item) {
                $entry = $feed['type'] === 'school'
                    ? $this->fromSchoolItem($item, $feed)
                    : $this->fromAggregatorItem($item);

                if (! $entry || $this->exists($entry)) {
                    continue;
                }

                if ($this->option('dry-run')) {
                    $this->line("[{$entry['published_at']}] {$entry['title']} ({$entry['author']})");
                } else {
                    $entry['slug'] = $this->uniqueSlug($entry['title']);
                    News::create($entry);
                }
                $added++;
            }
        }

        $this->info($this->option('dry-run')
            ? "{$added} berita baru ditemukan (dry run, tidak disimpan)."
            : "{$added} berita baru diimpor.");

        return self::SUCCESS;
    }

    private function fetch(string $url): SimpleXMLElement
    {
        $body = Http::timeout(20)
            ->withUserAgent('Mozilla/5.0 (compatible; SmansaPortal/1.0; +news-import)')
            ->get($url)
            ->throw()
            ->body();

        $xml = @simplexml_load_string($body, SimpleXMLElement::class, LIBXML_NOCDATA);
        if (! $xml) {
            throw new \RuntimeException('respons bukan RSS yang valid');
        }

        return $xml;
    }

    private function fromSchoolItem(SimpleXMLElement $item, array $feed): ?array
    {
        $date = $this->date((string) $item->pubDate);
        if (! $date) {
            return null;
        }

        $html = (string) ($item->children('content', true)->encoded ?? '') ?: (string) $item->description;
        preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $img);
        $title = html_entity_decode(trim((string) $item->title), ENT_QUOTES | ENT_HTML5);

        $link = (string) $item->link;
        $body = HtmlSanitizer::clean($html ?: '<p>'.e($title).'</p>');
        if (! str_contains($link, 'sman1mojokerto.sch.id')) {
            $body .= '<p><em>Sumber: <a href="'.e($link).'" target="_blank" rel="noopener">'.e($feed['name']).'</a></em></p>';
        }

        return [
            'title' => $title,
            'category' => $this->guessCategory($title.' '.strip_tags($html)),
            'source' => 'manual',
            'source_url' => $link,
            'excerpt' => Str::limit(trim(html_entity_decode(strip_tags((string) $item->description ?: $html), ENT_QUOTES | ENT_HTML5)), 280),
            'content' => $body,
            'image_url' => $img[1] ?? Setting::get('news_default_image'),
            'author' => 'Tim Humas Smansa',
            'is_featured' => false,
            'is_published' => (bool) config('news_import.auto_publish'),
            'views' => 0,
            'published_at' => $date->toDateString(),
        ];
    }

    private function fromAggregatorItem(SimpleXMLElement $item): ?array
    {
        $date = $this->date((string) $item->pubDate);
        $rawTitle = html_entity_decode(trim((string) $item->title), ENT_QUOTES | ENT_HTML5);
        $publisher = trim((string) $item->source) ?: Str::afterLast($rawTitle, ' - ');
        $title = $rawTitle;
        // Google appends " - Publisher" (sometimes twice, e.g. "- Popline - Popline.id").
        while (Str::contains($title, ' - ') && Str::startsWith(Str::lower($publisher), Str::lower(trim(Str::afterLast($title, ' - '))))) {
            $title = trim(Str::beforeLast($title, ' - '));
        }

        if (! $date
            || ! preg_match(config('news_import.must_match'), $title)
            || preg_match(config('news_import.exclude'), $rawTitle)) {
            return null;
        }

        $link = (string) $item->link;

        // Only the headline and a link are stored: the article text belongs to the publisher.
        return [
            'title' => $title,
            'category' => $this->guessCategory($title),
            'source' => 'media',
            'source_url' => $link,
            'excerpt' => "Liputan {$publisher} tentang SMAN 1 Kota Mojokerto. Baca artikel lengkapnya di situs {$publisher}.",
            'content' => '<p>Berita ini diterbitkan oleh <b>'.e($publisher).'</b> pada '.e($date->translatedFormat('d F Y')).'.</p>'
                .'<p><a href="'.e($link).'" target="_blank" rel="noopener">Baca selengkapnya di '.e($publisher).' &rarr;</a></p>',
            'image_url' => Setting::get('news_default_image'),
            'author' => Str::limit($publisher, 120, ''),
            'is_featured' => false,
            'is_published' => (bool) config('news_import.auto_publish'),
            'views' => 0,
            'published_at' => $date->toDateString(),
        ];
    }

    private function date(string $raw): ?Carbon
    {
        try {
            $date = Carbon::parse($raw)->timezone(config('app.timezone'));
        } catch (\Throwable) {
            return null;
        }

        return $date->greaterThanOrEqualTo(now()->subDays((int) config('news_import.max_age_days'))) && $date->lte(now()->addDay())
            ? $date
            : null;
    }

    private function exists(array $entry): bool
    {
        foreach (config('news_import.skip_titles', []) as $skip) {
            if (Str::lower(trim($skip)) === Str::lower(trim($entry['title']))) {
                return true;
            }
        }

        if (News::where('source_url', $entry['source_url'])->exists()
            || News::where('slug', Str::slug($entry['title']))->exists()) {
            return true;
        }

        // Same story under a reworded headline: most of the shorter title's keywords appear in the other.
        $words = $this->keywords($entry['title']);
        $this->titleIndex ??= News::pluck('title')->map(fn ($t) => $this->keywords($t))->all();

        foreach ($this->titleIndex as $existing) {
            $shorter = min(count($words), count($existing));
            if ($shorter >= 3 && count(array_intersect($words, $existing)) / $shorter >= 0.75) {
                return true;
            }
        }
        $this->titleIndex[] = $words;

        return false;
    }

    private ?array $titleIndex = null;

    private function keywords(string $title): array
    {
        $stop = ['sman', 'sma', 'negeri', '1', 'satu', 'kota', 'mojokerto', 'smansa', 'dan', 'di', 'ke', 'dari', 'yang', 'untuk', 'dengan', 'lewat', 'pada', 'the'];
        $tokens = preg_split('/[^\pL\pN]+/u', Str::lower($title), -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_unique(array_diff($tokens, $stop)));
    }

    private function guessCategory(string $text): string
    {
        return match (true) {
            (bool) preg_match('/juara|prestasi|medali|menang|raih|peringkat|olimpiade|lomba/i', $text) => 'Prestasi',
            (bool) preg_match('/adiwiyata|lingkungan|sampah|hijau/i', $text) => 'Adiwiyata',
            (bool) preg_match('/spmb|ppdb|pendaftaran|snbp|snbt|ptn|lulus|wisuda|ijazah|kurikulum|rapor|ujian/i', $text) => 'Akademik',
            (bool) preg_match('/osis|ekskul|ekstrakurikuler|siswa|pelajar|dbl|pramuka/i', $text) => 'Kesiswaan',
            default => 'Sekolah',
        };
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::limit(Str::slug($title), 180, '') ?: 'berita';
        $slug = $base;
        for ($i = 2; News::where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
