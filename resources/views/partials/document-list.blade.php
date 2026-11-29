{{-- Daftar dokumen. Ukuran dihitung dari file asli; file yang belum ada tidak diberi ukuran. --}}
@if($documents->isEmpty())
    <p class="empty-note">Belum ada dokumen di bagian ini.</p>
@else
<ul class="dl-list">
    @foreach($documents as $doc)
    @php($url = $doc->url())
    <li class="dl-item {{ $url ? '' : 'is-pending' }}">
        <span class="dl-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z"/><path d="M14 3v5h5M9 13h6M9 17h4"/></svg>
        </span>
        <div class="dl-text">
            <h4>{{ $doc->title }}@if($doc->year) <span class="dl-year">{{ $doc->year }}</span>@endif</h4>
            <span>
                @if($url)
                    {{ collect([$doc->extension(), $doc->sizeLabel(), $doc->category, $doc->published_at?->translatedFormat('d F Y')])->filter()->join(' • ') }}
                @else
                    {{ collect([$doc->category, $emptyLabel])->filter()->join(' • ') }}
                @endif
            </span>
        </div>
        @if($url)
        <a href="{{ $url }}" class="dl-btn" @if($doc->isExternal()) target="_blank" rel="noopener" @else download @endif>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11m0 0-4-4m4 4 4-4M5 20h14"/></svg>
            <span>Unduh<span class="sr-only"> {{ $doc->title }}</span></span>
        </a>
        @else
        <span class="dl-status">{{ $emptyLabel }}</span>
        @endif
    </li>
    @endforeach
</ul>
@endif
