@extends('layouts.app')

@section('title', 'Kesiswaan, Prestasi & Ekstrakurikuler — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Papan prestasi siswa SMAN 1 Kota Mojokerto dan pilihan ekstrakurikuler olahraga, seni, keagamaan, media, dan ilmiah.')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span>Kesiswaan &amp; Prestasi</span>
        </div>
        <h1>Prestasi &amp; Ekstrakurikuler</h1>
        <p>Ruang aktualisasi minat, bakat, olahraga, riset ilmiah, dan kepemimpinan siswa SMAN 1 Kota Mojokerto.</p>
    </div>
</div>

<section id="prestasi">
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Papan Prestasi Siswa Smansa</h2>
                <p class="lead">Capaian siswa dari yang terbaru, lengkap dengan waktu dan tingkat kompetisi.</p>
            </div>
        </div>

        <!-- Vue 3 Interactive Achievement Filter Component -->
        <div
            id="vue-achievement-board"
            data-prop-initial-achievements='@json($achievements)'
        >@include('partials.achievement-list', ['achievements' => $achievements])</div>
    </div>
</section>

<section id="ekskul" style="background:var(--sky)">
    <div class="wrap">
        <div class="head" data-reveal>
            <div>
                <h2>{{ $extracurriculars->count() }} Ekstrakurikuler Aktif</h2>
                <p class="lead">Wadah olahraga, keagamaan, seni, media, dan ilmiah yang bisa dipilih setiap siswa Smansa.</p>
            </div>
        </div>

        @php($icons = [
            'ball' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>',
            'book' => '<path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2V5Z"/><path d="M4 19a2 2 0 0 1 2-2h13M9 7h6M9 11h4"/>',
            'music' => '<path d="M9 18V5l11-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="17" cy="16" r="3"/>',
            'dance' => '<circle cx="12" cy="4" r="2"/><path d="M12 6v6l-4 4M12 12l4 4M8 9l4-2 4 2M9 21l3-5 3 5"/>',
            'pen' => '<path d="M4 20h16M14.5 4.5l5 5L9 20H4v-5L14.5 4.5Z"/>',
            'camera' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="m8 7 1.5-3h5L16 7"/><circle cx="12" cy="13.5" r="3.5"/>',
            'flask' => '<path d="M9 3h6M10 3v6L4.5 18.5A1.7 1.7 0 0 0 6 21h12a1.7 1.7 0 0 0 1.5-2.5L14 9V3"/><path d="M7 15h10"/>',
            'tent' => '<path d="M12 3 2 21h20L12 3Z"/><path d="m12 13-4 8h8l-4-8Z"/>',
            'chat' => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12Z"/><path d="M8.5 12h7M8.5 9h4"/>',
        ])

        <div class="chip-scroll" role="group" aria-label="Filter kategori ekstrakurikuler" data-filter-for="ekskul-grid">
            <button type="button" class="pill-btn active" data-filter="*" aria-pressed="true">Semua <small>{{ $extracurriculars->count() }}</small></button>
            @foreach($extracurriculars->groupBy('category') as $cat => $items)
            <button type="button" class="pill-btn" data-filter="{{ $cat }}" aria-pressed="false">{{ $cat }} <small>{{ $items->count() }}</small></button>
            @endforeach
        </div>

        <div class="ekskul-grid" id="ekskul-grid">
            @foreach($extracurriculars as $ekskul)
            <article class="ekskul-card" data-category="{{ $ekskul->category }}" data-reveal style="--d: {{ ($loop->index % 3) * 80 }}ms">
                <div class="ekskul-media {{ $ekskul->image_url ? '' : 'is-cover' }}">
                    @if($ekskul->image_url)
                        <img src="{{ $ekskul->image_url }}" alt="Dokumentasi ekstrakurikuler {{ $ekskul->name }} SMAN 1 Kota Mojokerto" loading="lazy" width="640" height="420">
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$ekskul->icon] !!}</svg>
                    @endif
                    <span class="ekskul-cat">{{ $ekskul->category }}</span>
                </div>
                <div class="ekskul-body">
                    <span class="ekskul-cat-inline">{{ $ekskul->category }}</span>
                    <h3>{{ $ekskul->name }}</h3>
                    <p>{{ $ekskul->description }}</p>
                    @if($ekskul->schedule || $ekskul->coach)
                    <p class="ekskul-meta">{{ collect([$ekskul->schedule, $ekskul->coach])->filter()->join(' · ') }}</p>
                    @endif
                    @if($ekskul->achievement_highlight)
                    <p class="ekskul-award">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4ZM7 6H4v1a3 3 0 0 0 3 3M17 6h3v1a3 3 0 0 1-3 3"/></svg>
                        {{ $ekskul->achievement_highlight }}
                    </p>
                    @endif
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
