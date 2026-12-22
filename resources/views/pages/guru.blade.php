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

        @if($sampleCount)
        <p class="guru-source">
            Kartu berlabel @include('partials.sample-tag') adalah contoh untuk presentasi dan akan diganti data Dapodik.
        </p>
        @endif
    </div>
</section>

@if(\App\Models\Setting::guruZoomEnabled())
    @include('partials.staff-zoom-modal')
@endif

<script>
(() => {
    const PER_PAGE = 20;

    const buildPages = (total, cur) => {
        if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
        const pages = [1];
        if (cur > 3) pages.push('...');
        for (let p = Math.max(2, cur - 1); p <= Math.min(total - 1, cur + 1); p++) pages.push(p);
        if (cur < total - 2) pages.push('...');
        pages.push(total);
        return pages;
    };

    document.querySelectorAll('[data-staff-panel]').forEach((panel) => {
        const items = [...panel.querySelectorAll('.guru-item')];
        const chips = [...panel.querySelectorAll('.guru-chips .chip')];
        const search = panel.querySelector('.guru-search');
        const empty = panel.querySelector('.guru-empty');
        const count = panel.querySelector('[data-count-shown]');
        const pagNav = panel.querySelector('[data-staff-pagination]');
        const pagBtns = panel.querySelector('[data-staff-pagination-btns]');
        let filter = '';
        let currentPage = 1;

        const renderPagination = (totalPages) => {
            if (!pagNav || !pagBtns) return;
            pagBtns.innerHTML = '';
            if (totalPages <= 1) {
                pagNav.hidden = true;
                return;
            }
            pagNav.hidden = false;

            const makeBtn = (label, targetPage, { disabled = false, active = false } = {}) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'news-page-btn' + (active ? ' is-active' : '');
                btn.textContent = label;
                btn.disabled = disabled;
                if (active) btn.setAttribute('aria-current', 'page');
                btn.addEventListener('click', () => {
                    if (disabled || targetPage === currentPage) return;
                    currentPage = targetPage;
                    apply(false, true);
                });
                return btn;
            };

            pagBtns.appendChild(makeBtn('← Sebelumnya', currentPage - 1, { disabled: currentPage <= 1 }));
            buildPages(totalPages, currentPage).forEach((p) => {
                if (p === '...') {
                    const dots = document.createElement('span');
                    dots.className = 'news-page-dots';
                    dots.setAttribute('aria-hidden', 'true');
                    dots.textContent = '…';
                    pagBtns.appendChild(dots);
                } else {
                    pagBtns.appendChild(makeBtn(String(p), p, { active: p === currentPage }));
                }
            });
            pagBtns.appendChild(makeBtn('Berikutnya →', currentPage + 1, { disabled: currentPage >= totalPages }));
        };

        const apply = (resetPage = true, preserveAnchor = false) => {
            const beforeTop = preserveAnchor && pagNav && !pagNav.hidden ? pagNav.getBoundingClientRect().top : null;
            if (resetPage) currentPage = 1;

            const q = search.value.trim().toLowerCase();
            const matched = items.filter((li) => (!filter || li.dataset.subject === filter) && (!q || li.dataset.search.includes(q)));
            const paginated = matched.length > PER_PAGE;
            const totalPages = paginated ? Math.ceil(matched.length / PER_PAGE) : 1;
            currentPage = Math.min(Math.max(1, currentPage), totalPages);

            const start = (currentPage - 1) * PER_PAGE;
            const end = start + PER_PAGE;
            const visibleSet = new Set(paginated ? matched.slice(start, end) : matched);

            items.forEach((li) => {
                li.hidden = !visibleSet.has(li);
            });
            empty.hidden = matched.length > 0;
            if (count) count.textContent = matched.length;
            renderPagination(totalPages);

            if (beforeTop !== null && pagNav && !pagNav.hidden) {
                const diff = pagNav.getBoundingClientRect().top - beforeTop;
                if (Math.abs(diff) > 1) {
                    window.scrollTo({ top: Math.max(0, window.scrollY + diff), left: window.scrollX, behavior: 'auto' });
                }
            }
        };

        chips.forEach((chip) => chip.addEventListener('click', () => {
            chips.forEach((c) => {
                c.classList.toggle('is-active', c === chip);
                c.setAttribute('aria-pressed', String(c === chip));
            });
            filter = chip.dataset.filter;
            apply(true, false);
        }));
        search.addEventListener('input', () => apply(true, false));
        panel.querySelector('[data-reset]')?.addEventListener('click', () => {
            search.value = '';
            chips[0]?.click();
            apply(true, false);
        });
        apply(true, false);
    });
})();
</script>
@endsection
