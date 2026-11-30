@extends('layouts.app')

@section('title', 'Data Pendidik — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Daftar sebagian guru dan tenaga pendidik SMAN 1 Kota Mojokerto beserta mata pelajaran yang diampu.')

@php($logo = '/images/logo-smansa.png')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <a href="{{ route('profil') }}">Profil</a> &rsaquo; <span>Data Pendidik</span>
        </div>
        <h1>Tenaga Pendidik Smansa</h1>
        <p>Menampilkan {{ $teachers->count() }} data pendidik yang sudah terhimpun (daftar sebagian, menunggu data lengkap dari sekolah).</p>
    </div>
</div>

<section>
    <div class="wrap">
        <p class="guru-partial-note" role="note">
            Daftar sebagian, menunggu data lengkap dari sekolah (beberapa mata pelajaran seperti Matematika, Fisika, dan Kimia belum tercantum).
        </p>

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
                    <article class="idcard" aria-label="{{ $t->name }}, {{ $t->role }}">
                        <span class="idcard-inner">
                            <span class="idcard-face idcard-front">
                                <span class="idcard-school">SMAN 1 KOTA MOJOKERTO</span>
                                <span class="idcard-body">
                                    <span class="idcard-photo">
                                        @if($t->photo_url)
                                            <img src="{{ $t->photo_url }}" alt="Foto {{ $t->name }}" loading="lazy" width="480" height="720">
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
                                <img class="idcard-seal" src="{{ $logo }}" alt="" loading="lazy" width="54" height="47">
                                <span class="idcard-band">Tenaga Pendidik</span>
                            </span>
                        </span>
                    </article>
                </li>
            @endforeach
        </ul>
        <p class="guru-empty" hidden>Tidak ada guru yang cocok dengan pencarian.</p>
        <p class="guru-source">Sumber data awal: <a href="https://sman1mojokerto.sch.id/data-pendidik/" target="_blank" rel="noopener">Data Pendidik situs sekolah</a> (daftar sebagian, menunggu pembaruan lengkap dari sekolah).</p>
    </div>
</section>

<script>
(() => {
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
