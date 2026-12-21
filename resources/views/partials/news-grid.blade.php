{{-- Versi server-rendered daftar berita; diganti NewsExplorer (Vue) saat JS aktif. --}}
@php
    $totalNews = $news->count();
    $paginated = $totalNews > 20;
    $page = max(1, (int) request('halaman', 1));
    $totalPages = $paginated ? (int) ceil($totalNews / 20) : 1;
    $page = min($page, max(1, $totalPages));
    $visibleNews = $paginated ? $news->forPage($page, 20) : $news;
@endphp
<div class="news-grid">
    @foreach($visibleNews as $item)
    <a href="{{ route('berita.show', $item->slug) }}" class="card" style="border:1px solid var(--line);border-radius:20px;padding:16px;background:var(--paper)">
        <div class="ph"><img src="{{ $item->image_url }}" alt="" loading="lazy" decoding="async" width="640" height="400"></div>
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
            @unless($item->isLegacySiteSource())
                <span class="src {{ $item->source !== 'instagram' ? 'manual' : '' }}">{{ $item->sourceLabel() }}</span>
            @endunless
            <span class="level">{{ $item->category }}</span>
        </div>
        <h3>{{ $item->title }}</h3>
        <p style="font-size:14px;color:var(--muted)">{{ $item->excerpt }}</p>
        <time class="date" datetime="{{ $item->published_at->toDateString() }}">{{ $item->published_at->translatedFormat('d F Y') }}</time>
    </a>
    @endforeach
</div>
@if($paginated)
<nav class="news-pagination" aria-label="Halaman berita">
    <div class="news-pagination-btns">
        @if($page > 1)
            <a class="news-page-btn" href="{{ request()->fullUrlWithQuery(['halaman' => $page - 1]) }}">&larr; Sebelumnya</a>
        @else
            <span class="news-page-btn is-disabled" aria-disabled="true">&larr; Sebelumnya</span>
        @endif
        @for($p = 1; $p <= $totalPages; $p++)
            <a class="news-page-btn{{ $p === $page ? ' is-active' : '' }}" @if($p === $page) aria-current="page" @endif href="{{ request()->fullUrlWithQuery(['halaman' => $p]) }}">{{ $p }}</a>
        @endfor
        @if($page < $totalPages)
            <a class="news-page-btn" href="{{ request()->fullUrlWithQuery(['halaman' => $page + 1]) }}">Berikutnya &rarr;</a>
        @else
            <span class="news-page-btn is-disabled" aria-disabled="true">Berikutnya &rarr;</span>
        @endif
    </div>
</nav>
@endif
