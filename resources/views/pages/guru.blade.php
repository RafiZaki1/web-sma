@extends('layouts.app')

@section('title', 'Data Pendidik — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Kenali guru dan tenaga pendidik SMAN 1 Kota Mojokerto beserta mata pelajaran dan kata motivasi mereka.')

@php($logo = 'https://sman1mojokerto.sch.id/wp-content/uploads/2025/05/cropped-images.jpeg')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <a href="{{ route('profil') }}">Profil</a> &rsaquo; <span>Data Pendidik</span>
        </div>
        <h1>Tenaga Pendidik Smansa</h1>
        <p>{{ $teachers->count() }} guru yang mendampingi siswa SMAN 1 Kota Mojokerto setiap hari. Klik kartu untuk membaliknya dan membaca kata motivasi dari masing-masing guru.</p>
    </div>
</div>

<section>
    <div class="wrap">
        <div class="guru-toolbar">
            <div class="guru-chips" role="group" aria-label="Saring menurut mata pelajaran">
                <button type="button" class="chip is-active" data-filter="">Semua</button>
                @foreach($subjects as $subject)
                    <button type="button" class="chip" data-filter="{{ \Illuminate\Support\Str::lower($subject) }}">{{ $subject }}</button>
                @endforeach
            </div>
            <input type="search" class="guru-search" placeholder="Cari nama guru…" aria-label="Cari nama guru">
        </div>

        <ul class="guru-grid" role="list">
            @foreach($teachers as $t)
                <li class="guru-item" data-search="{{ \Illuminate\Support\Str::lower($t->name.' '.$t->role) }}">
                    <button type="button" class="idcard" aria-pressed="false" aria-label="Kartu {{ $t->name }}, {{ $t->role }}. Tekan untuk membalik.">
                        <span class="idcard-inner">
                            {{-- Front: teacher identity --}}
                            <span class="idcard-face idcard-front">
                                <span class="idcard-school">SMAN 1 KOTA MOJOKERTO</span>
                                <span class="idcard-body">
                                    <span class="idcard-photo">
                                        @if($t->photo_url)
                                            <img src="{{ $t->photo_url }}" alt="" loading="lazy">
                                        @else
                                            <span class="idcard-initials">{{ $t->initials }}</span>
                                        @endif
                                    </span>
                                    <span class="idcard-info">
                                        <span class="idcard-big">{{ \Illuminate\Support\Str::upper($t->card_name) }}</span>
                                        <span class="idcard-field"><small>NAMA</small>{{ $t->name }}</span>
                                        <span class="idcard-row">
                                            <span class="idcard-field"><small>{{ $t->role === 'Kepala Sekolah' ? 'JABATAN' : 'MATA PELAJARAN' }}</small>{{ preg_replace('/^Guru\s+/i', '', $t->role) }}</span>
                                        </span>
                                        <span class="idcard-row">
                                            <span class="idcard-field"><small>{{ $t->nip ? 'NIP' : 'STATUS' }}</small>{{ $t->nip ?: 'Tenaga Pendidik' }}</span>
                                        </span>
                                    </span>
                                </span>
                                <img class="idcard-seal" src="{{ $logo }}" alt="" loading="lazy">
                                <span class="idcard-band">Smansa Pasti Bisa <span aria-hidden="true">↻</span></span>
                            </span>

                            {{-- Back: motivational words --}}
                            <span class="idcard-face idcard-back" aria-hidden="true">
                                <span class="idcard-watermark" style="background-image:url('{{ $logo }}')"></span>
                                <span class="idcard-school">KATA MOTIVASI</span>
                                @if($t->motto)
                                    <span class="idcard-quote">“{{ $t->motto }}”</span>
                                    <span class="idcard-sign">— {{ $t->name }}</span>
                                @else
                                    <span class="idcard-quote">“Smansa Pasti Bisa.”</span>
                                    <span class="idcard-sign">Semboyan SMAN 1 Kota Mojokerto</span>
                                @endif
                                <span class="idcard-band">{{ $t->role }}</span>
                            </span>
                        </span>
                    </button>
                </li>
            @endforeach
        </ul>
        <p class="guru-empty" hidden>Tidak ada guru yang cocok dengan pencarian.</p>
        <p class="guru-source">Sumber data: <a href="https://sman1mojokerto.sch.id/data-pendidik/" target="_blank" rel="noopener">Data Pendidik situs resmi SMAN 1 Kota Mojokerto</a>.</p>
    </div>
</section>

<script>
(() => {
    document.querySelectorAll('.idcard').forEach((card) => {
        card.addEventListener('click', () => {
            const flipped = card.getAttribute('aria-pressed') !== 'true';
            card.setAttribute('aria-pressed', String(flipped));
            card.querySelector('.idcard-front').setAttribute('aria-hidden', String(flipped));
            card.querySelector('.idcard-back').setAttribute('aria-hidden', String(!flipped));
        });
    });

    const items = [...document.querySelectorAll('.guru-item')];
    const chips = [...document.querySelectorAll('.guru-chips .chip')];
    const search = document.querySelector('.guru-search');
    const empty = document.querySelector('.guru-empty');
    let filter = '';

    const apply = () => {
        const q = search.value.trim().toLowerCase();
        let shown = 0;
        items.forEach((li) => {
            const text = li.dataset.search;
            const ok = (!filter || text.includes(filter)) && (!q || text.includes(q));
            li.hidden = !ok;
            if (ok) shown++;
        });
        empty.hidden = shown > 0;
    };

    chips.forEach((chip) => chip.addEventListener('click', () => {
        chips.forEach((c) => c.classList.toggle('is-active', c === chip));
        filter = chip.dataset.filter;
        apply();
    }));
    search.addEventListener('input', apply);
})();
</script>
@endsection
