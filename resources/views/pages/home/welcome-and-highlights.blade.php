<!-- Sambutan Kepala Sekolah -->
@php
    $principalPhoto = trim((string) ($stats['principal_photo'] ?? '')) ?: '/images/kepala-sekolah.webp';
    $principalQuote = trim((string) ($stats['principal_quote'] ?? '')) ?: config('sekolah.kepala_sekolah.draf_kutipan');
    $principalName = trim((string) ($stats['principal_name'] ?? '')) ?: config('sekolah.kepala_sekolah.nama');
    $principalRole = trim((string) ($stats['principal_role'] ?? '')) ?: config('sekolah.kepala_sekolah.jabatan');
@endphp
<section class="welcome welcome-principal">
    <div class="wrap">
        <figure data-reveal>
            <img src="{{ $principalPhoto }}" alt="Foto {{ $principalName }}, {{ $principalRole }}" loading="lazy" width="800" height="1427">
        </figure>
        <div data-reveal style="--d: 120ms">
            <span class="eyebrow eyebrow-type" data-typewriter="Sambutan Kepala Sekolah" aria-label="Sambutan Kepala Sekolah">
                <span class="type-text">Sambutan Kepala Sekolah</span><span class="type-cursor" aria-hidden="true"></span>
            </span>
            <blockquote class="quote-type" data-typewriter="“{{ $principalQuote }}”" data-typewriter-speed="34" data-typewriter-once="1" aria-label="“{{ $principalQuote }}”">
                <span class="type-text">“{{ $principalQuote }}”</span><span class="type-cursor" aria-hidden="true"></span>
            </blockquote>
            <cite>{{ $principalName }}<span>{{ $principalRole }}</span></cite>
            <a href="{{ route('profil') }}#pimpinan" class="btn btn-ink" style="margin-top:24px">Baca profil &amp; sambutan lengkap</a>
        </div>
    </div>
</section>

<!-- Prestasi (Vue Filterable Component) + Agenda -->
<section id="prestasi">
    <div class="wrap two">
        <div>
            <div class="head" data-reveal>
                <h2>Prestasi terbaru</h2>
                <a href="{{ route('prestasi') }}" class="more-link">Semua prestasi &rarr;</a>
            </div>
            <div
                id="vue-achievement-board" data-reveal
                data-prop-initial-achievements='@json($achievements)'
                data-prop-limit="5"
            >@include('partials.achievement-list', ['achievements' => $achievements->take(5)])</div>
        </div>

        <div id="agenda">
            <div class="head" data-reveal>
                <h2>Agenda</h2>
                <a href="{{ route('pengumuman') }}#kalender" class="more-link">Kalender &rarr;</a>
            </div>
            <div data-reveal style="--d: 120ms">
                @include('partials.agenda-list', ['agendas' => $agendas, 'compact' => true])
            </div>
        </div>
    </div>
</section>

<!-- Galeri Kegiatan (Vue 3 Filterable Lightbox Component) -->
<section id="galeri" style="padding-top:0">
    <div class="wrap">
        <div class="head" data-reveal>
            <div>
                <h2>Galeri kegiatan</h2>
                <p class="lead">Klik foto untuk memperbesar dan melihat cerita di balik setiap kegiatan Smansa.</p>
            </div>
            <a href="{{ route('ekskul') }}" class="more-link">Kegiatan siswa &rarr;</a>
        </div>

        <div
            id="vue-gallery-lightbox" data-reveal
            data-prop-initial-galleries='@json($galleries)'
        ><div class="gallery">@foreach($galleries as $g)<figure class="{{ $g->grid_class }}"><img src="{{ $g->image_url }}" alt="{{ $g->title }}" loading="lazy" width="800" height="600"><figcaption>{{ $g->title }}</figcaption></figure>@endforeach</div></div>
    </div>
</section>

<!-- SPMB CTA Band -->
<section class="spmb" id="spmb">
    <div class="wrap">
        <div data-reveal>
            <h2>Mau jadi bagian dari Smansa?</h2>
            <p>Semua informasi SPMB ada di satu tempat: jalur, kuota, simulasi rekomendasi jalur, dan persyaratan. Ada pertanyaan? Panitia siap membantu lewat WhatsApp.</p>
            <div class="spmb-actions">
                <a href="{{ route('spmb') }}" class="btn btn-ink">Buka panduan &amp; simulasi SPMB</a>
                <a href="{{ \App\Support\Sekolah::waUrl('spmb') }}" target="_blank" rel="noopener" class="btn btn-wa">Tanya via WhatsApp<span class="sr-only"> (membuka WhatsApp)</span></a>
            </div>
        </div>
        <ol class="steps" data-reveal style="--d: 150ms">
            <li>Pilih jalur: domisili, afirmasi, prestasi, atau mutasi</li>
            <li>Siapkan dokumen dan daftar di spmbjatim.net</li>
            <li>Pantau pengumuman dan lakukan daftar ulang</li>
        </ol>
    </div>
</section>
