@extends('layouts.app')

@section('title', 'Data Pendidik & Tenaga Kependidikan — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Daftar guru per mata pelajaran dan tenaga kependidikan SMAN 1 Kota Mojokerto.')

@php
    $logo = '/images/logo-smansa-sm.webp';
    $sampleCount = $teachers->where('is_sample', true)->count() + $staff->where('is_sample', true)->count();
@endphp

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <a href="{{ route('profil') }}">Profil</a> &rsaquo; <span aria-current="page">Data Pendidik</span>
        </nav>
        <h1>Pendidik &amp; Tenaga Kependidikan</h1>
        <p>{{ $teachers->count() }} tenaga pendidik dari {{ $subjects->count() }} mata pelajaran, didukung {{ $staff->count() }} tenaga kependidikan.</p>
    </div>
</div>

<section>
    <div class="wrap">
        <div class="tabs guru-tabs" data-tabs>
            <div class="tab-list" role="tablist" aria-label="Kelompok staf" hidden>
                <button type="button" role="tab" id="tab-pendidik" aria-controls="pendidik" aria-selected="true">Tenaga Pendidik <small>{{ $teachers->count() }}</small></button>
                <button type="button" role="tab" id="tab-tendik" aria-controls="tendik" aria-selected="false" tabindex="-1">Tenaga Kependidikan <small>{{ $staff->count() }}</small></button>
            </div>

            <div class="tab-panel" role="tabpanel" id="pendidik" aria-labelledby="tab-pendidik" data-staff-panel>
                <h2 class="tab-panel-title">Tenaga Pendidik</h2>
                <div class="guru-toolbar">
                    <div class="guru-chips chip-scroll" role="group" aria-label="Saring menurut mata pelajaran">
                        <button type="button" class="chip is-active" data-filter="" aria-pressed="true">Semua</button>
                        @foreach($subjects as $subject)
                            <button type="button" class="chip" data-filter="{{ \Illuminate\Support\Str::lower($subject) }}" aria-pressed="false">{{ $subject }}</button>
                        @endforeach
                    </div>
                    <label class="sr-only" for="guru-q">Cari nama guru atau mata pelajaran</label>
                    <input id="guru-q" type="search" class="guru-search" placeholder="Cari nama atau mapel…" value="{{ request('q') }}" autocomplete="off" maxlength="60">
                </div>
                @include('partials.staff-grid', ['people' => $teachers, 'band' => 'Tenaga Pendidik'])
            </div>

            <div class="tab-panel" role="tabpanel" id="tendik" aria-labelledby="tab-tendik" data-staff-panel>
                <h2 class="tab-panel-title">Tenaga Kependidikan</h2>
                <div class="guru-toolbar">
                    <p class="muted-note">Staf tata usaha, perpustakaan, laboratorium, dan keamanan yang mendukung layanan sekolah.</p>
                    <label class="sr-only" for="tendik-q">Cari nama atau jabatan</label>
                    <input id="tendik-q" type="search" class="guru-search" placeholder="Cari nama atau jabatan…" value="{{ request('q') }}" autocomplete="off" maxlength="60">
                </div>
                @include('partials.staff-grid', ['people' => $staff, 'band' => 'Tenaga Kependidikan'])
            </div>
        </div>

        <p class="guru-source">
            Sumber: <a href="https://sman1mojokerto.sch.id/data-pendidik/" target="_blank" rel="noopener">Data Pendidik situs sekolah<span class="sr-only"> (membuka tab baru)</span></a>.
            @if($sampleCount)
            Kartu berlabel @include('partials.sample-tag') adalah contoh untuk presentasi dan akan diganti data Dapodik.
            @endif
        </p>
    </div>
</section>

@if(\App\Models\Setting::guruZoomEnabled())
    @include('partials.staff-zoom-modal')
@endif

<script>
(() => {
    document.querySelectorAll('[data-staff-panel]').forEach((panel) => {
        const items = [...panel.querySelectorAll('.guru-item')];
        const chips = [...panel.querySelectorAll('.guru-chips .chip')];
        const search = panel.querySelector('.guru-search');
        const empty = panel.querySelector('.guru-empty');
        const count = panel.querySelector('[data-count-shown]');
        let filter = '';

        const apply = () => {
            const q = search.value.trim().toLowerCase();
            let shown = 0;
            items.forEach((li) => {
                const text = li.dataset.search;
                const ok = (!filter || li.dataset.subject === filter) && (!q || text.includes(q));
                li.hidden = !ok;
                if (ok) shown++;
            });
            empty.hidden = shown > 0;
            if (count) count.textContent = shown;
        };

        chips.forEach((chip) => chip.addEventListener('click', () => {
            chips.forEach((c) => {
                c.classList.toggle('is-active', c === chip);
                c.setAttribute('aria-pressed', String(c === chip));
            });
            filter = chip.dataset.filter;
            apply();
        }));
        search.addEventListener('input', apply);
        panel.querySelector('[data-reset]')?.addEventListener('click', () => {
            search.value = '';
            chips[0]?.click();
            apply();
        });
        if (search.value) apply();
    });
})();
</script>
@endsection
