<div class="page-hero profile-hero">
    <div class="wrap">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span>Profil Sekolah</span>
        </div>
        <h1>Mengenal Smansa</h1>
        <p>Lebih dari empat dekade di jantung Kota Mojokerto, SMAN 1 Kota Mojokerto tumbuh dari 4 ruang kelas menjadi sekolah Adiwiyata Nasional yang mengantar puluhan siswanya ke PTN setiap tahun.</p>
        <nav class="profile-jump" aria-label="Isi halaman profil">
            <a href="#kenapa">Kenapa Smansa</a>
            <a href="#sejarah">Sejarah</a>
            <a href="#lambang">Arti lambang</a>
            <a href="#visi-misi">Visi &amp; misi</a>
            <a href="#pimpinan">Kepala sekolah</a>
            <a href="#struktur">Struktur organisasi</a>
            <a href="{{ route('sarpras') }}">Sarana prasarana</a>
            <a href="{{ route('guru') }}">Data pendidik</a>
        </nav>
    </div>
</div>

<div class="slogan-band" role="region" aria-label="Semboyan sekolah" data-marquee>
    <div class="slogan-track">
        @foreach([false, true] as $copy)
        <ul @if($copy) aria-hidden="true" @endif>
            @foreach($slogans as $slogan)<li>{{ $slogan }}</li>@endforeach
        </ul>
        @endforeach
    </div>
</div>

<section id="kenapa">
    <div class="wrap">
        <div class="head" data-reveal>
            <div>
                <span class="eyebrow">Untuk calon siswa</span>
                <h2>Alasan memilih Smansa</h2>
                <p class="lead">Setiap poin di bawah disertai tautan rujukan yang dapat dibuka langsung.</p>
            </div>
        </div>
        <p class="swipe-hint" aria-hidden="true">Geser untuk lihat semua <span>&rarr;</span></p>
        <div class="why-grid">
            @foreach($reasons as $r)
            <article class="why-card" data-reveal style="--d: {{ ($loop->index % 3) * 90 }}ms">
                <div class="why-top">
                    <span class="why-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $r['icon'] !!}</svg></span>
                    <span class="why-tag">{{ $r['tag'] }}</span>
                </div>
                <h3>{{ $r['title'] }}</h3>
                <p>{{ $r['text'] }}</p>
                @if(!empty($r['src']) && ! str_contains((string) $r['src'], 'sman1mojokerto.sch.id'))
                    <a href="{{ $r['src'] }}" class="why-src" @if(str_starts_with($r['src'], 'http')) target="_blank" rel="noopener" @endif>Lihat buktinya &rarr;</a>
                @endif
            </article>
            @endforeach
        </div>
    </div>
</section>

<section id="sejarah" style="background:var(--sky)">
    <div class="wrap">
        <div class="head" data-reveal>
            <div>
                <span class="eyebrow">Jejak perjalanan</span>
                <h2>Dari 4 ruang kelas di Jl. Irian Jaya</h2>
                <p class="lead">Empat nama, satu alamat yang sama sejak 1981.</p>
            </div>
        </div>
        <ol class="timeline">
            @foreach($timeline as $t)
            <li data-reveal style="--d: {{ min($loop->index, 3) * 70 }}ms">
                <span class="timeline-year">{{ $t['year'] }}</span>
                <div class="timeline-body">
                    <h3>{{ $t['title'] }}</h3>
                    <p>{{ $t['text'] }}@if(!empty($t['src']) && ! str_contains((string) $t['src'], 'sman1mojokerto.sch.id')) <a href="{{ $t['src'] }}" target="_blank" rel="noopener" class="cite">sumber</a>@endif</p>
                </div>
            </li>
            @endforeach
        </ol>
    </div>
</section>

<section id="lambang">
    <div class="wrap emblem">
        <figure class="emblem-logo" data-reveal>
            <img src="/images/logo-smansa.webp" alt="Lambang SMA Negeri 1 Kota Mojokerto" width="240" height="210" loading="lazy" decoding="async">
        </figure>
        <div>
            <div data-reveal>
                <span class="eyebrow">Makna di balik lambang</span>
                <h2>Setiap warna punya pesan</h2>
                <p class="lead">Berlandaskan Pancasila, siswa Smansa dibina untuk bercita-cita tinggi, maju, dan memberi pencerahan bagi bangsa dengan semangat yang berapi namun tetap damai.</p>
            </div>
            <ol class="emblem-list">
                @foreach($emblem as $e)
                <li data-reveal style="--d: {{ $loop->index * 70 }}ms">
                    <b>{{ $e['part'] }}</b>
                    <span>{{ $e['meaning'] }}</span>
                </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
