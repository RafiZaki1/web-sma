{{-- Versi server-rendered daftar berita; diganti NewsExplorer (Vue) saat JS aktif. --}}
<div class="news-grid">
    @foreach($news as $item)
    <a href="{{ route('berita.show', $item->slug) }}" class="card" style="border:1px solid var(--line);border-radius:20px;padding:16px;background:var(--paper)">
        <div class="ph"><img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" width="640" height="400"></div>
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
            <span class="src {{ $item->source !== 'instagram' ? 'manual' : '' }}">{{ $item->sourceLabel() }}</span>
            <span class="level">{{ $item->category }}</span>
        </div>
        <h3>{{ $item->title }}</h3>
        <p style="font-size:14px;color:var(--muted)">{{ $item->excerpt }}</p>
        <time class="date" datetime="{{ $item->published_at->toDateString() }}">{{ $item->published_at->translatedFormat('d F Y') }}</time>
    </a>
    @endforeach
</div>
