@extends('layouts.app')

@section('title', 'Denah Interaktif 2D — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Peta denah 2D interaktif SMA Negeri 1 Mojokerto dengan pencari rute jalan kaki dan petunjuk arah dari Pos Penjagaan ke Ruang Guru, TU, kelas, dan fasilitas sekolah.')
@section('crumb', 'Denah 2D')

@section('content')
<section class="page-head">
    <div class="wrap">
        <p class="eyebrow">Navigasi Lingkungan Sekolah</p>
        <h1>Denah Interaktif 2D SMAN 1 Mojokerto</h1>
        <p class="lead">
            Pilih lokasi asal (misalnya <strong>Pos Penjagaan</strong>) dan tujuan (misalnya <strong>Ruang Guru</strong>) untuk melihat jalur terpendek beserta petunjuk arah langkah demi langkah.
        </p>
    </div>
</section>

<section class="section" style="padding-top: 24px;">
    <div class="wrap">
        <div
            id="vue-campus-map"
            data-prop-config='@json($mapConfig)'
        >
            <noscript>
                <p>Aktifkan JavaScript untuk menggunakan penunjuk arah interaktif pada denah 2D sekolah.</p>
                <img src="/images/denah-sman1-mojokerto.jpg" alt="Denah SMA Negeri 1 Mojokerto" style="width:100%;height:auto;border-radius:16px;">
            </noscript>
        </div>
    </div>
</section>
@endsection
