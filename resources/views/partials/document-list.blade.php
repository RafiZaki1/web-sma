{{-- Daftar dokumen. Ukuran dihitung dari file asli; dokumen tanpa file tidak ditampilkan. --}}
@php($documents = $documents->filter(fn ($d) => $d->url() !== null)->values())
@if($documents->isEmpty())
    <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z"/><path d="M14 3v5h5"/></svg>
        <p><b>Belum ada dokumen di bagian ini.</b>@if(\App\Models\Setting::ppidEnabled()) Butuh dokumen tertentu? Ajukan lewat <a href="{{ route('ppid') }}#permohonan">permohonan informasi</a>.@else Butuh dokumen tertentu? Hubungi tata usaha lewat <a href="{{ route('kontak') }}">halaman kontak</a>.@endif</p>
    </div>
@else
<ul class="dl-list">
    @foreach($documents as $doc)
    <li class="dl-item">
        <span class="dl-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z"/><path d="M14 3v5h5M9 13h6M9 17h4"/></svg>
            <b>{{ $doc->extension() }}</b>
        </span>
        <div class="dl-text">
            <h3>{{ $doc->title }}@if($doc->is_sample) @include('partials.sample-tag', ['label' => 'Contoh'])@endif</h3>
            <span>{{ collect([$doc->sizeLabel(), $doc->category, $doc->published_at ? 'Diterbitkan '.$doc->published_at->translatedFormat('d M Y') : null])->filter()->join(' • ') }}</span>
        </div>
        <a href="{{ $doc->url() }}" class="dl-btn" @if($doc->isExternal()) target="_blank" rel="noopener" @else download @endif>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11m0 0-4-4m4 4 4-4M5 20h14"/></svg>
            <span>Unduh<span class="sr-only"> {{ $doc->title }} ({{ $doc->extension() }}{{ $doc->sizeLabel() ? ', '.$doc->sizeLabel() : '' }})</span></span>
        </a>
    </li>
    @endforeach
</ul>
@endif
