@extends('layouts.app')

@section('title', 'Pengumuman & Kalender Akademik — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Pengumuman resmi, agenda, dan kalender akademik SMAN 1 Kota Mojokerto.')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">Pengumuman</span>
        </nav>
        <h1>Pengumuman</h1>
        <p>Pengumuman sekolah, agenda kegiatan, dan kalender akademik dalam satu halaman.</p>
    </div>
</div>

<section>
    <div class="wrap">
        @php($gradOn = !empty($graduationConfig['enabled']))
        <div class="chip-scroll" role="group" aria-label="Saring isi pengumuman" data-filter-for="pengumuman-list">
            <button type="button" class="pill-btn active" data-filter="*" aria-pressed="true">Semua <small>{{ $announcements->count() + $agendas->count() + ($gradOn ? 1 : 0) }}</small></button>
            @if($gradOn)
                <button type="button" class="pill-btn" data-filter="kelulusan" aria-pressed="false">Cek Kelulusan</button>
            @endif
            <button type="button" class="pill-btn" data-filter="info" aria-pressed="false">Pengumuman <small>{{ $announcements->count() }}</small></button>
            <button type="button" class="pill-btn" data-filter="kalender" aria-pressed="false">Kalender Akademik <small>{{ $agendas->count() }}</small></button>
        </div>

        <div id="pengumuman-list" class="announce-list">
            @if($gradOn)
                <div id="kelulusan" data-category="kelulusan">
                    <div class="head">
                        <div>
                            <h2>{{ $graduationConfig['title'] }}</h2>
                            <p class="lead">{{ $graduationConfig['note'] }}</p>
                        </div>
                        <span class="badge" style="background:rgba(29,70,145,.1);color:var(--heading,#1D4691);border-color:rgba(29,70,145,.2)">Tahun Ajaran {{ $graduationConfig['year'] }}</span>
                    </div>
                    <div
                        id="vue-graduation-checker"
                        data-prop-config='@json($graduationConfig)'
                    >
                        <noscript>
                            <p class="empty-note">Aktifkan JavaScript untuk memeriksa status kelulusan siswa.</p>
                        </noscript>
                    </div>
                </div>
            @endif

            <div id="info" data-category="info">
                <div class="head">
                    <div>
                        <h2>Pengumuman Sekolah</h2>
                        <p class="lead">Informasi resmi untuk siswa dan orang tua, dari yang terbaru.</p>
                    </div>
                </div>
                @if($announcements->isEmpty())
                    <p class="empty-note">Belum ada pengumuman.</p>
                @else
                    @php($noticeCats = $announcements->pluck('category')->filter()->unique()->values())
                    <div class="notice-board" data-notice-board>
                        @if($announcements->count() > 2)
                            <div class="notice-toolbar">
                                <div class="notice-chips chip-scroll" role="group" aria-label="Filter kategori pengumuman">
                                    <button type="button" class="notice-chip is-active" data-notice-cat="" aria-pressed="true">Semua <small>{{ $announcements->count() }}</small></button>
                                    @foreach($noticeCats as $cat)
                                        <button type="button" class="notice-chip" data-notice-cat="{{ \Illuminate\Support\Str::lower($cat) }}" aria-pressed="false">{{ $cat }}</button>
                                    @endforeach
                                </div>
                                <div class="notice-search-wrap">
                                    <label class="sr-only" for="notice-search">Cari pengumuman</label>
                                    <input id="notice-search" type="search" class="notice-search" data-notice-search placeholder="Cari pengumuman (mis. parenting, rapor)…" autocomplete="off" maxlength="60">
                                </div>
                            </div>
                        @endif

                        <div class="notice-grid" data-notice-grid>
                            @foreach($announcements as $item)
                                @php($isLong = mb_strlen($item->body) > 170 || substr_count($item->body, "\n") >= 3)
                                <article
                                    class="notice-card{{ $item->is_pinned ? ' is-pinned' : '' }}"
                                    data-notice-item
                                    data-cat="{{ \Illuminate\Support\Str::lower($item->category) }}"
                                    data-search="{{ \Illuminate\Support\Str::lower($item->title.' '.$item->category.' '.$item->audience.' '.$item->body) }}"
                                >
                                    <div class="notice-card-head">
                                        <div class="notice-card-tags">
                                            @if($item->is_pinned)
                                                <span class="notice-pill notice-pill--pin">Penting</span>
                                            @endif
                                            <span class="notice-pill">{{ $item->category }}</span>
                                        </div>
                                        <time class="notice-date" datetime="{{ $item->published_at->format('Y-m-d') }}">
                                            {{ $item->published_at->translatedFormat('d M Y') }}
                                        </time>
                                    </div>
                                    <h3 class="notice-title">{{ $item->title }}</h3>
                                    @if($item->audience)
                                        <p class="notice-audience">Untuk: {{ $item->audience }}</p>
                                    @endif
                                    <div class="notice-body{{ $isLong ? ' is-clamped' : '' }}" data-notice-body>{!! nl2br(e($item->body)) !!}</div>
                                    @if($isLong || $item->attachment_url || $item->link_url)
                                        <div class="notice-foot">
                                            @if($isLong)
                                                <button type="button" class="notice-more-btn" data-notice-toggle aria-expanded="false">Baca selengkapnya</button>
                                            @endif
                                            @if($item->link_url)
                                                <a href="{{ $item->link_url }}" target="_blank" rel="noopener" class="notice-attach">
                                                    Buka Tautan &nearr;
                                                </a>
                                            @endif
                                            @if($item->attachment_url)
                                                <a href="{{ $item->attachment_url }}" target="_blank" rel="noopener" class="notice-attach">
                                                    Unduh Lampiran &rarr;
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        </div>

                        <p class="empty-note notice-empty" data-notice-empty hidden>Tidak ada pengumuman yang cocok dengan pencarian Anda.</p>

                        <div class="notice-loadmore-wrap" data-notice-more-wrap hidden>
                            <button type="button" class="btn btn-line" data-notice-more>Tampilkan pengumuman lainnya</button>
                        </div>
                    </div>

                    <script>
                    (() => {
                        const board = document.querySelector('[data-notice-board]');
                        if (!board) return;
                        const items = [...board.querySelectorAll('[data-notice-item]')];
                        const chips = [...board.querySelectorAll('[data-notice-cat]')];
                        const search = board.querySelector('[data-notice-search]');
                        const empty = board.querySelector('[data-notice-empty]');
                        const moreWrap = board.querySelector('[data-notice-more-wrap]');
                        const moreBtn = board.querySelector('[data-notice-more]');
                        const step = window.matchMedia('(max-width: 640px)').matches ? 4 : 6;

                        let activeCat = '';
                        let visibleLimit = step;

                        const render = () => {
                            const q = (search?.value || '').trim().toLowerCase();
                            const matched = items.filter((el) => {
                                const okCat = !activeCat || el.dataset.cat === activeCat;
                                const okQ = !q || el.dataset.search.includes(q);
                                return okCat && okQ;
                            });

                            items.forEach((el) => { el.hidden = true; });
                            matched.slice(0, visibleLimit).forEach((el) => { el.hidden = false; });

                            if (empty) empty.hidden = matched.length > 0;
                            const remaining = matched.length - visibleLimit;
                            if (moreWrap && moreBtn) {
                                moreWrap.hidden = remaining <= 0;
                                if (remaining > 0) {
                                    moreBtn.textContent = `Tampilkan pengumuman lainnya (+${remaining})`;
                                }
                            }
                        };

                        chips.forEach((chip) => chip.addEventListener('click', () => {
                            chips.forEach((c) => {
                                c.classList.toggle('is-active', c === chip);
                                c.setAttribute('aria-pressed', String(c === chip));
                            });
                            activeCat = chip.dataset.noticeCat || '';
                            visibleLimit = step;
                            render();
                        }));

                        search?.addEventListener('input', () => {
                            visibleLimit = step;
                            render();
                        });

                        moreBtn?.addEventListener('click', () => {
                            visibleLimit += step;
                            render();
                        });

                        board.querySelectorAll('[data-notice-toggle]').forEach((btn) => {
                            btn.addEventListener('click', () => {
                                const body = btn.closest('[data-notice-item]')?.querySelector('[data-notice-body]');
                                if (!body) return;
                                const expanded = btn.getAttribute('aria-expanded') === 'true';
                                body.classList.toggle('is-clamped', expanded);
                                btn.setAttribute('aria-expanded', String(!expanded));
                                btn.textContent = expanded ? 'Baca selengkapnya' : 'Ringkas';
                            });
                        });

                        render();
                    })();
                    </script>
                @endif
            </div>

            <div id="kalender" data-category="kalender">
                <div class="head">
                    <div>
                        <h2>Agenda &amp; Kalender Akademik</h2>
                        <p class="lead">Kegiatan sekolah dari yang terdekat, lengkap dengan waktu dan lokasi.</p>
                    </div>
                    <a href="{{ route('akademik') }}#unduhan" class="more-link">Unduh kalender pendidikan &rarr;</a>
                </div>
                @include('partials.agenda-list', ['agendas' => $agendas, 'withDescription' => true])
            </div>
        </div>
    </div>
</section>
@endsection
