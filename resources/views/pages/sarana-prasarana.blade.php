@extends('layouts.app')

@section('title', 'Sarana & Prasarana — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Fasilitas belajar SMAN 1 Kota Mojokerto: ruang kelas, laboratorium, perpustakaan, masjid, aula, lapangan, dan area Adiwiyata.')

@php
    use App\Models\Facility;
    use App\Support\Sekolah;

    $dbFacilities = Facility::activeList();
    if ($dbFacilities) {
        $items = $dbFacilities->map(fn ($f) => [
            'nama' => $f->name,
            'jumlah' => (string) ($f->quantity ?? ''),
            'foto' => (string) ($f->photo_url ?? ''),
            'deskripsi' => (string) ($f->description ?? ''),
            'has_count' => Sekolah::filled($f->quantity ?? ''),
            'has_photo' => Sekolah::filled($f->photo_url ?? ''),
        ]);
    } else {
        $items = collect(config('sekolah.sarpras'))->map(fn ($f) => $f + [
            'has_count' => Sekolah::filled($f['jumlah']),
            'has_photo' => Sekolah::filled($f['foto']) && is_file(public_path(ltrim($f['foto'], '/'))),
        ]);
    }
@endphp

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <a href="{{ route('profil') }}">Profil</a> &rsaquo; <span aria-current="page">Sarana Prasarana</span>
        </nav>
        <h1>Sarana &amp; Prasarana</h1>
        <p>Fasilitas pendukung belajar di kampus Smansa, Jl. Irian Jaya No. 1, di atas lahan seluas {{ number_format(config('sekolah.identitas.luas_tanah_m2'), 0, ',', '.') }} m².</p>
    </div>
</div>

<section>
    <div class="wrap">
        <ul class="facility-grid">
            @foreach($items as $f)
            <li class="facility-card">
                <div class="facility-media">
                    @if($f['has_photo'])
                        <img src="{{ $f['foto'] }}" alt="{{ $f['nama'] }} SMAN 1 Kota Mojokerto" loading="lazy" width="480" height="300">
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 10h.01M15 10h.01"/></svg>
                    @endif
                </div>
                <div class="facility-body">
                    <h2>{{ $f['nama'] }}</h2>
                    <p>{{ $f['deskripsi'] }}</p>
                    @if($f['has_count'])
                        <p class="facility-count">Jumlah: <b>{{ $f['jumlah'] }}</b></p>
                    @endif
                </div>
            </li>
            @endforeach
        </ul>
    </div>
</section>
@endsection
