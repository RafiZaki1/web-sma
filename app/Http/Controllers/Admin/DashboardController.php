<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\Extracurricular;
use App\Models\Gallery;
use App\Models\News;
use App\Models\SpmbInquiry;
use App\Models\Teacher;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const LEVELS = ['Internasional', 'Nasional', 'Provinsi', 'Kabupaten', 'Kota'];

    public function __invoke(): View
    {
        $monthStart = now()->startOfMonth();
        $inbox = SpmbInquiry::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.dashboard', [
            'kpis' => $this->kpis($monthStart, $inbox),
            'monthly' => $this->monthly(),
            'inbox' => collect(['Baru', 'Diproses', 'Selesai'])->mapWithKeys(fn ($s) => [$s => (int) ($inbox[$s] ?? 0)]),
            'levels' => $this->achievementLevels(),
            'categories' => News::published()->selectRaw('category, count(*) as total')->groupBy('category')->orderByDesc('total')->pluck('total', 'category'),
            'popular' => News::published()->orderByDesc('views')->limit(5)->get(['title', 'slug', 'views', 'published_at', 'category']),
            'agendas' => Agenda::whereDate('event_date', '>=', today())->orderBy('event_date')->limit(4)->get(),
            'activities' => $this->activities(),
            'todos' => $this->todos($inbox),
        ]);
    }

    private function kpis(Carbon $monthStart, Collection $inbox): array
    {
        $published = News::published();

        return [
            ['label' => 'Berita tayang', 'value' => (clone $published)->count(), 'icon' => 'news', 'tone' => 'blue',
                'delta' => News::published()->where('published_at', '>=', $monthStart)->count(), 'deltaText' => 'bulan ini', 'href' => route('admin.news.index')],
            ['label' => 'Total dibaca', 'value' => (int) (clone $published)->sum('views'), 'icon' => 'eye', 'tone' => 'sun',
                'delta' => (int) News::published()->where('published_at', '>=', now()->subDays(30))->sum('views'), 'deltaText' => 'dari berita 30 hari', 'href' => route('admin.news.index')],
            ['label' => 'Prestasi', 'value' => Achievement::count(), 'icon' => 'trophy', 'tone' => 'leaf',
                'delta' => Achievement::where('year', (int) date('Y'))->count(), 'deltaText' => 'tahun '.date('Y'), 'href' => route('admin.resource.index', 'prestasi')],
            ['label' => 'Pendidik aktif', 'value' => Teacher::where('is_active', true)->count(), 'icon' => 'users', 'tone' => 'sky',
                'delta' => null, 'deltaText' => 'tampil di situs', 'href' => route('admin.resource.index', 'guru')],
            ['label' => 'Ekstrakurikuler', 'value' => Extracurricular::count(), 'icon' => 'run', 'tone' => 'violet',
                'delta' => null, 'deltaText' => 'ekskul resmi', 'href' => route('admin.resource.index', 'ekskul')],
            ['label' => 'Inbox SPMB', 'value' => (int) $inbox->sum(), 'icon' => 'inbox', 'tone' => 'red',
                'delta' => (int) ($inbox['Baru'] ?? 0), 'deltaText' => 'belum dibalas', 'href' => route('admin.resource.index', 'inbox-spmb')],
        ];
    }

    /** Berita terbit & jumlah pembacanya per bulan, 12 bulan terakhir (dikelompokkan di PHP agar jalan di MySQL & SQLite). */
    private function monthly(): Collection
    {
        $first = now()->startOfMonth()->subMonths(11);
        $rows = News::published()->where('published_at', '>=', $first)->get(['published_at', 'views'])
            ->groupBy(fn (News $n) => $n->published_at->format('Y-m'));

        return collect(range(0, 11))->map(function (int $i) use ($first, $rows) {
            $month = $first->copy()->addMonths($i);
            $group = $rows->get($month->format('Y-m'), collect());

            return [
                'label' => $month->translatedFormat('M'),
                'full' => $month->translatedFormat('F Y'),
                'count' => $group->count(),
                'views' => (int) $group->sum('views'),
                'current' => $i === 11,
            ];
        });
    }

    private function achievementLevels(): Collection
    {
        $counts = Achievement::query()->selectRaw('level, count(*) as total')->groupBy('level')->pluck('total', 'level');

        return collect(self::LEVELS)->mapWithKeys(fn ($l) => [$l => (int) ($counts[$l] ?? 0)])
            ->merge($counts->except(self::LEVELS)->map(fn ($v) => (int) $v));
    }

    private function activities(): Collection
    {
        $sources = [
            [News::class, 'title', 'Berita', 'news', 'tone-blue', fn ($m) => route('admin.news.edit', $m)],
            [Achievement::class, 'title', 'Prestasi', 'trophy', 'tone-leaf', fn ($m) => route('admin.resource.edit', ['prestasi', $m->id])],
            [Agenda::class, 'title', 'Agenda', 'calendar', 'tone-sky', fn ($m) => route('admin.resource.edit', ['agenda', $m->id])],
            [Gallery::class, 'title', 'Galeri', 'image', 'tone-violet', fn ($m) => route('admin.resource.edit', ['galeri', $m->id])],
            [Teacher::class, 'name', 'Pendidik', 'users', 'tone-sky', fn ($m) => route('admin.resource.edit', ['guru', $m->id])],
            [Extracurricular::class, 'name', 'Ekskul', 'run', 'tone-violet', fn ($m) => route('admin.resource.edit', ['ekskul', $m->id])],
            [SpmbInquiry::class, 'name', 'Inbox SPMB', 'inbox', 'tone-red', fn ($m) => route('admin.resource.edit', ['inbox-spmb', $m->id])],
        ];

        return collect($sources)->flatMap(function (array $src) {
            [$model, $titleCol, $module, $icon, $tone, $link] = $src;

            return $model::query()->whereNotNull('updated_at')->latest('updated_at')->limit(6)->get()->map(fn ($m) => [
                'title' => $m->{$titleCol},
                'verb' => $model === SpmbInquiry::class ? 'Pertanyaan masuk dari' : ($m->created_at?->eq($m->updated_at) ? 'Ditambahkan' : 'Diperbarui'),
                'module' => $module,
                'icon' => $icon,
                'tone' => $tone,
                'href' => $link($m),
                'at' => $m->updated_at,
            ]);
        })->sortByDesc('at')->take(6)->values();
    }

    private function todos(Collection $inbox): array
    {
        $todos = [];
        if ($n = (int) ($inbox['Baru'] ?? 0)) {
            $todos[] = ['text' => "{$n} pertanyaan SPMB baru belum dibalas", 'href' => route('admin.resource.index', 'inbox-spmb'), 'red' => true];
        }
        if ($n = (int) ($inbox['Diproses'] ?? 0)) {
            $todos[] = ['text' => "{$n} pertanyaan SPMB masih diproses", 'href' => route('admin.resource.index', 'inbox-spmb')];
        }
        $last = News::published()->max('published_at');
        if (! $last || Carbon::parse($last)->lt(now()->subDays(30))) {
            $todos[] = ['text' => 'Belum ada berita baru dalam 30 hari terakhir', 'href' => route('admin.news.create')];
        }
        if ($n = News::where('is_published', false)->count()) {
            $todos[] = ['text' => "{$n} berita disembunyikan dari situs", 'href' => route('admin.news.index', ['status' => 'hidden'])];
        }
        if (! Agenda::whereDate('event_date', '>=', today())->exists()) {
            $todos[] = ['text' => 'Belum ada agenda mendatang di kalender', 'href' => route('admin.resource.create', 'agenda')];
        }
        if ($n = Teacher::where('is_active', true)->where(fn ($q) => $q->whereNull('photo_url')->orWhere('photo_url', ''))->count()) {
            $todos[] = ['text' => "{$n} pendidik belum punya foto", 'href' => route('admin.resource.index', 'guru')];
        }
        if ($n = Extracurricular::where(fn ($q) => $q->whereNull('image_url')->orWhere('image_url', ''))->count()) {
            $todos[] = ['text' => "{$n} ekskul belum punya foto kegiatan", 'href' => route('admin.resource.index', 'ekskul')];
        }

        return $todos;
    }
}
