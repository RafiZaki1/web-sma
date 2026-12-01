<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\Document;
use App\Models\Extracurricular;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Setting;
use App\Models\SpmbInquiry;
use App\Models\SpmbTrack;
use App\Models\Teacher;
use App\Support\PageIndex;
use App\Support\Search;
use App\Support\Sekolah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolPortalController extends Controller
{
    /** Agenda terverifikasi mulai hari ini, kronologis. */
    private function upcomingAgendas(?int $limit = null)
    {
        return Agenda::published()
            ->whereDate('event_date', '>=', today())
            ->orderBy('event_date')
            ->when($limit, fn ($q) => $q->take($limit))
            ->get();
    }

    private function schoolStats(): array
    {
        return array_merge(Setting::values(), ['extracurricular_count' => (string) Extracurricular::count()]);
    }

    public function home(): View
    {
        $featuredNews = News::headline();
        $sideNews = News::published()->where('id', '!=', optional($featuredNews)->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(2)
            ->get();
        $achievements = Achievement::latestFirst()->get();
        $agendas = $this->upcomingAgendas(4);
        $galleries = Gallery::orderByDesc('taken_at')->get();
        $spmbTracks = SpmbTrack::all();

        return view('pages.home', [
            'stats' => $this->schoolStats(),
            'featuredNews' => $featuredNews,
            'sideNews' => $sideNews,
            'achievements' => $achievements,
            'agendas' => $agendas,
            'galleries' => $galleries,
            'spmbTracks' => $spmbTracks,
        ]);
    }

    public function profil(): View
    {
        return view('pages.profil', [
            'stats' => $this->schoolStats(),
        ]);
    }

    public function akademik(): View
    {
        return view('pages.akademik', [
            'stats' => $this->schoolStats(),
            'agendas' => $this->upcomingAgendas(),
            'documents' => Document::section('unduhan')->get()->filter->isAvailable()->values(),
        ]);
    }

    public function kesiswaan(): View
    {
        return view('pages.kesiswaan', [
            'stats' => $this->schoolStats(),
            'achievements' => Achievement::latestFirst()->get(),
            'extracurriculars' => Extracurricular::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function guru(): View
    {
        $all = Teacher::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $teachers = $all->where('staff_type', '!=', 'tendik')->values();

        return view('pages.guru', [
            'stats' => $this->schoolStats(),
            'teachers' => $teachers,
            'staff' => $all->where('staff_type', 'tendik')->values(),
            'subjects' => $teachers->reject(fn ($t) => $t->role === 'Kepala Sekolah')
                ->map(fn ($t) => $this->subjectGroup($t->role))->unique()->sort()->values(),
        ]);
    }

    public function proposal(): View
    {
        return view('pages.proposal', ['stats' => $this->schoolStats()]);
    }

    /** Simulasi panel admin: data awal diambil dari isi website, perubahan hanya di browser. */
    public function adminDemo(): View
    {
        return view('pages.admin-demo', [
            'stats' => $this->schoolStats(),
            'demoNews' => News::published()->orderByDesc('published_at')->take(8)
                ->get(['id', 'title', 'category', 'source', 'source_url', 'author', 'excerpt', 'published_at', 'image_url'])
                ->map(fn ($n) => [
                    'id' => $n->id, 'title' => $n->title, 'category' => $n->category, 'image' => $n->image_url,
                    'date' => $n->published_at->toDateString(), 'status' => 'Terbit',
                    'summary' => (string) $n->excerpt, 'sourceUrl' => (string) $n->source_url,
                ]),
            'demoAgendas' => Agenda::published()->orderBy('event_date')->take(8)->get()
                ->map(fn ($a) => [
                    'id' => $a->id, 'title' => $a->title, 'date' => $a->event_date->toDateString(),
                    'time' => $a->time_range, 'location' => $a->location, 'category' => $a->category,
                ]),
            'demoDocuments' => Document::section('unduhan')->get()
                ->filter->isAvailable()
                ->map(fn ($d) => [
                    'id' => $d->id, 'title' => $d->title, 'category' => $d->category, 'size' => $d->sizeLabel(),
                    'type' => $d->extension(), 'date' => $d->published_at?->toDateString(),
                ])->values(),
        ]);
    }

    public function privasi(): View
    {
        return view('pages.privasi', ['stats' => $this->schoolStats()]);
    }

    public function petaSitus(): View
    {
        return view('pages.peta-situs', [
            'stats' => $this->schoolStats(),
            'groups' => collect(PageIndex::all())->groupBy('group'),
            'latestNews' => News::published()->orderByDesc('published_at')->take(10)->get(['title', 'slug', 'published_at']),
        ]);
    }

    /** "Guru Bahasa Indonesia dan Bahasa Jawa" -> "Bahasa Indonesia" (first subject, used for filter chips). */
    private function subjectGroup(string $role): string
    {
        $subject = trim(preg_replace('/^Guru\s+/i', '', $role));

        return trim(preg_split('/\s+(dan|&)\s+/i', $subject)[0]);
    }

    public function beritaIndex(Request $request): View
    {
        return view('pages.berita.index', [
            'stats' => $this->schoolStats(),
            'allNews' => News::published()->orderByDesc('published_at')->orderByDesc('id')->take(60)->get(News::LIST_COLUMNS),
            'query' => mb_substr(trim((string) $request->query('q', '')), 0, 80),
        ]);
    }

    public function beritaShow(string $slug): View
    {
        $news = News::published()->where('slug', $slug)->firstOrFail();
        if (! session()->has("viewed_news.{$news->id}")) {
            $news->increment('views');
            session()->put("viewed_news.{$news->id}", true);
        }

        $relatedNews = News::published()->where('id', '!=', $news->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('pages.berita.show', [
            'stats' => $this->schoolStats(),
            'news' => $news,
            'relatedNews' => $relatedNews,
        ]);
    }

    public function spmb(): View
    {
        return view('pages.spmb', [
            'stats' => $this->schoolStats(),
            'spmbTracks' => SpmbTrack::all(),
        ]);
    }

    public function kontak(): View
    {
        return view('pages.kontak', [
            'stats' => $this->schoolStats(),
        ]);
    }

    /**
     * Pencarian global (modal "Cari info"): halaman, berita, guru & staf, unduhan, agenda,
     * prestasi, dan ekskul. Setiap hasil membawa URL tujuan agar bisa langsung dibuka.
     */
    public function apiSearch(Request $request): JsonResponse
    {
        $q = mb_substr(trim((string) $request->query('q', '')), 0, 80);
        $newsUrl = fn ($n) => route('berita.show', $n->slug, false);
        $agendaRow = fn ($a) => ['title' => $a->title, 'meta' => $a->event_date->translatedFormat('d M Y').' · '.$a->location, 'url' => route('akademik', [], false).'#kalender'];

        if (mb_strlen($q) < 2) {
            return response()->json([
                'query' => $q,
                'groups' => array_values(array_filter([
                    ['key' => 'news', 'label' => 'Berita terbaru', 'items' => News::published()->orderByDesc('published_at')->take(3)->get(['title', 'slug', 'category', 'published_at'])
                        ->map(fn ($n) => ['title' => $n->title, 'meta' => $n->category.' · '.$n->published_at->translatedFormat('d M Y'), 'url' => $newsUrl($n)])->all()],
                    ['key' => 'agendas', 'label' => 'Agenda terdekat', 'items' => Agenda::published()->whereDate('event_date', '>=', today())->orderBy('event_date')->take(3)->get()->map($agendaRow)->all()],
                    ['key' => 'pages', 'label' => 'Halaman populer', 'items' => collect(PageIndex::all())->whereIn('route', ['spmb', 'guru', 'ppid'])->where('is_section', false)
                        ->map(fn ($p) => ['title' => $p['title'], 'meta' => $p['description'], 'url' => $p['url']])->values()->all()],
                ], fn ($g) => $g['items'])),
            ]);
        }

        $groups = [
            ['key' => 'pages', 'label' => 'Halaman', 'items' => array_map(fn ($p) => ['title' => $p['title'], 'meta' => $p['description'], 'url' => $p['url']], PageIndex::search($q, 4))],
            ['key' => 'news', 'label' => 'Berita', 'items' => News::published()
                ->where(fn ($w) => Search::any($w, ['title', 'excerpt', 'category'], $q))
                ->orderByDesc('published_at')->take(5)->get(['title', 'slug', 'category', 'published_at'])
                ->map(fn ($n) => ['title' => $n->title, 'meta' => $n->category.' · '.$n->published_at->translatedFormat('d M Y'), 'url' => $newsUrl($n)])->all()],
            ['key' => 'teachers', 'label' => 'Guru & staf', 'items' => Teacher::where('is_active', true)
                ->where(fn ($w) => Search::any($w, ['name', 'role'], $q))
                ->orderBy('sort_order')->take(5)->get(['name', 'role', 'staff_type'])
                ->map(fn ($t) => ['title' => $t->name, 'meta' => $t->role, 'url' => route('guru', ['q' => $t->plain_name], false).($t->staff_type === 'tendik' ? '#tendik' : '')])->all()],
            ['key' => 'documents', 'label' => 'Unduhan', 'items' => Document::where(fn ($w) => Search::any($w, ['title', 'category'], $q))
                ->orderBy('section')->orderBy('sort_order')->get()
                ->filter->isAvailable()->unique('title')->take(5)
                ->map(fn ($d) => ['title' => $d->title, 'meta' => collect([$d->extension(), $d->sizeLabel(), $d->category])->filter()->join(' · '), 'url' => $d->url(), 'download' => ! $d->isExternal()])->values()->all()],
            ['key' => 'agendas', 'label' => 'Agenda', 'items' => Agenda::published()->whereDate('event_date', '>=', today())
                ->where(fn ($w) => Search::any($w, ['title', 'location', 'category'], $q))
                ->orderBy('event_date')->take(4)->get()->map($agendaRow)->all()],
            ['key' => 'achievements', 'label' => 'Prestasi', 'items' => Achievement::where(fn ($w) => Search::any($w, ['title', 'student_name', 'level'], $q))
                ->latestFirst()->take(4)->get()
                ->map(fn ($a) => ['title' => $a->medal_label.' · '.$a->title, 'meta' => $a->student_name.' · '.$a->when, 'url' => route('kesiswaan', [], false).'#prestasi'])->all()],
            ['key' => 'extracurriculars', 'label' => 'Ekstrakurikuler', 'items' => Extracurricular::where(fn ($w) => Search::any($w, ['name', 'category', 'description'], $q))
                ->orderBy('sort_order')->take(3)->get()
                ->map(fn ($e) => ['title' => $e->name, 'meta' => $e->category, 'url' => route('kesiswaan', [], false).'#ekskul'])->all()],
        ];

        return response()->json([
            'query' => $q,
            'groups' => array_values(array_filter($groups, fn ($g) => $g['items'])),
        ]);
    }

    public function apiStoreInquiry(Request $request): JsonResponse
    {
        if (Sekolah::formsDisabled()) {
            return response()->json(['message' => 'Mode demo: pertanyaan tidak dikirim ke mana pun. Gunakan tombol WhatsApp untuk bertanya langsung ke panitia.'], 503);
        }

        // Honeypot: bot biasanya mengisi semua kolom. Balas seolah berhasil, tanpa menyimpan.
        if (filled($request->input('website'))) {
            return response()->json(['message' => 'Pertanyaan Anda telah tercatat.'], 201);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'school_origin' => 'required|string|max:120',
            'whatsapp' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s]{8,30}$/'],
            'track_interest' => 'required|string|max:60',
            'question' => 'required|string|max:1000',
        ], [
            'whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka, mis. 081234567890.',
        ]);

        $inquiry = SpmbInquiry::create($validated);

        return response()->json([
            'message' => 'Pertanyaan Anda telah tercatat oleh Panitia SPMB SMAN 1 Kota Mojokerto.',
            'reference' => 'SPMB-'.str_pad((string) $inquiry->id, 5, '0', STR_PAD_LEFT),
            'inquiry' => $inquiry->only(['id', 'name', 'track_interest', 'status']),
        ], 201);
    }
}
