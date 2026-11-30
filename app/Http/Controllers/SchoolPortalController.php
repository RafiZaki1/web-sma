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
            'documents' => Document::section('unduhan')->get(),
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
        $teachers = Teacher::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();

        return view('pages.guru', [
            'stats' => $this->schoolStats(),
            'teachers' => $teachers,
            'subjects' => $teachers->map(fn ($t) => $this->subjectGroup($t->role))->unique()->values(),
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

    // JSON API endpoints for Vue components
    public function apiSearch(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json([
                'news' => News::published()->orderByDesc('published_at')->take(3)->get(['id', 'title', 'slug', 'category', 'published_at']),
                'achievements' => Achievement::latestFirst()->take(3)->get(['id', 'title', 'student_name', 'medal_label', 'level', 'year', 'date_label']),
                'agendas' => Agenda::published()->whereDate('event_date', '>=', today())->orderBy('event_date')->take(2)->get(['id', 'title', 'event_date', 'location']),
            ]);
        }

        return response()->json([
            'news' => News::published()
                ->where(fn ($w) => Search::any($w, ['title', 'excerpt', 'category'], $q))
                ->orderByDesc('published_at')
                ->take(5)
                ->get(['id', 'title', 'slug', 'category', 'published_at']),
            'achievements' => Achievement::where(fn ($w) => Search::any($w, ['title', 'student_name', 'level'], $q))
                ->latestFirst()
                ->take(5)
                ->get(['id', 'title', 'student_name', 'medal_label', 'level', 'year', 'date_label']),
            'agendas' => Agenda::published()
                ->whereDate('event_date', '>=', today())
                ->where(fn ($w) => Search::any($w, ['title', 'location'], $q))
                ->orderBy('event_date')
                ->take(4)
                ->get(['id', 'title', 'event_date', 'location']),
        ]);
    }

    public function apiStoreInquiry(Request $request): JsonResponse
    {
        if (Sekolah::formsDisabled()) {
            $message = Sekolah::isPrototype()
                ? 'Formulir nonaktif pada mode prototipe. Silakan kunjungi situs resmi SMAN 1 Kota Mojokerto di '.Sekolah::officialSiteUrl()
                : 'Formulir online sedang tidak aktif. Silakan kirim pertanyaan lewat tombol WhatsApp Panitia SPMB.';

            return response()->json(['message' => $message], 503);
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
