@extends('layouts.app')

@section('title', 'Kesiswaan, Prestasi & Ekstrakurikuler — SMAN 1 Kota Mojokerto')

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
                <p class="lead">Filter capaian medali dan kejuaraan siswa berdasarkan tingkat kompetisi.</p>
            </div>
        </div>

        <!-- Vue 3 Interactive Achievement Filter Component -->
        <div
            id="vue-achievement-board"
            data-prop-initial-achievements='@json($achievements)'
        ></div>
    </div>
</section>

<section style="background:var(--sky)">
    <div class="wrap">
        <div class="head">
            <div>
                <h2>18 Wadah Ekstrakurikuler Aktif</h2>
                <p class="lead">Setiap siswa didorong memilih ekstrakurikuler sesuai passion akademik maupun non-akademik.</p>
            </div>
        </div>

        <div class="grid-3">
            @foreach($extracurriculars as $ekskul)
            <div class="surface-card" style="background:#fff;display:grid;gap:10px;align-content:space-between">
                <div>
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
                        <span class="src">{{ $ekskul->category }}</span>
                        <span style="font-size:12px;color:var(--muted)">{{ $ekskul->schedule }}</span>
                    </div>
                    <h3 style="margin-top:12px">{{ $ekskul->name }}</h3>
                    <p style="font-size:14px;color:var(--muted);margin-top:6px">{{ $ekskul->description }}</p>
                </div>
                @if($ekskul->achievement_highlight)
                <div style="margin-top:10px;padding:8px 12px;border-radius:10px;background:var(--sun-soft);color:#5E4800;font-size:12px;font-weight:600">
                    🏆 {{ $ekskul->achievement_highlight }}
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
