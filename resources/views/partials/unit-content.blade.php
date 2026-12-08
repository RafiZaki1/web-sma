{{--
    Berita, agenda, dan dokumen milik satu bidang; bagian yang kosong tidak dirender.
    Parameter: $unitName, $news, $agendas, $documents, $tint (latar bagian pertama)
--}}
@php
    $tint = $tint ?? false;
@endphp
@if($news->isNotEmpty())
<section id="berita" @if($tint) style="background:var(--sky)" @endif>
    <div class="wrap">
        <div class="head">
            <div><h2>Berita {{ $unitName }}</h2></div>
            <a href="{{ route('berita.index') }}" class="more-link">Semua berita &rarr;</a>
        </div>
        @include('partials.news-grid', ['news' => $news])
    </div>
</section>
@php
    $tint = ! $tint;
@endphp
@endif
@if($agendas->isNotEmpty())
<section id="agenda" @if($tint) style="background:var(--sky)" @endif>
    <div class="wrap">
        <div class="head">
            <div><h2>Agenda {{ $unitName }}</h2></div>
            <a href="{{ route('pengumuman') }}#kalender" class="more-link">Kalender lengkap &rarr;</a>
        </div>
        @include('partials.agenda-list', ['agendas' => $agendas, 'withDescription' => true])
    </div>
</section>
@php
    $tint = ! $tint;
@endphp
@endif
@if($documents->isNotEmpty())
<section id="dokumen" @if($tint) style="background:var(--sky)" @endif>
    <div class="wrap">
        <div class="head">
            <div><h2>Dokumen {{ $unitName }}</h2></div>
        </div>
        @include('partials.document-list', ['documents' => $documents])
    </div>
</section>
@endif
