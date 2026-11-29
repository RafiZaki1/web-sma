@extends('layouts.app')

@section('title', 'Informasi & Simulasi SPMB 2027 — SMAN 1 Kota Mojokerto')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span>SPMB 2027</span>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:8px 10px;align-items:center;margin-bottom:12px">
            <span class="badge" style="background:var(--sun);color:var(--ink);border:0">Tahun Ajaran 2027/2028</span>
            <span class="badge">Daya Tampung: 320 Siswa (10 Rombel)</span>
        </div>
        <h1>Pusat Informasi &amp; Simulasi SPMB</h1>
        <p>Panduan terpadu Sistem Penerimaan Murid Baru (SPMB) SMAN 1 Kota Mojokerto: kuota jalur, checklist persyaratan, kalkulator rekomendasi jalur, dan layanan konsultasi panitia.</p>
    </div>
</div>

<section style="background:var(--sky)">
    <div class="wrap">
        <!-- Vue 3 Interactive SPMB Simulator & Track Explorer + Inquiry Form -->
        <div
            id="vue-spmb-simulator"
            data-prop-tracks='@json($spmbTracks)'
            data-prop-whatsapp-number="{{ $stats['whatsapp_number'] }}"
        ></div>
    </div>
</section>

<section>
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Alur Resmi Pendaftaran SPMB Jawa Timur</h2>
                <p class="lead">Pastikan tidak ada tahapan yang terlewat sesuai jadwal resmi Dinas Pendidikan Provinsi Jawa Timur.</p>
            </div>
            <a href="https://spmbjatim.net" target="_blank" rel="noopener" class="more-link">Portal spmbjatim.net &nearr;</a>
        </div>

        <div class="grid-3">
            <div class="surface-card">
                <span class="medal m1" style="margin-bottom:12px">1</span>
                <h3>Pra-Pendaftaran &amp; Ambil PIN</h3>
                <p style="font-size:14px;color:var(--muted);margin-top:8px">
                    Login ke portal <b>spmbjatim.net</b>, unggah Kartu Keluarga &amp; SKL, tentukan titik koordinat rumah, dan lakukan verifikasi di SMAN terdekat untuk menerbitkan PIN.
                </p>
            </div>
            <div class="surface-card">
                <span class="medal m1" style="margin-bottom:12px">2</span>
                <h3>Pendaftaran Sesuai Tahap Jalur</h3>
                <p style="font-size:14px;color:var(--muted);margin-top:8px">
                    Pilih SMAN 1 Kota Mojokerto pada tahap yang sesuai (Tahap 1: Afirmasi/Lomba/Mutasi, Tahap 2: Nilai Akademik Rapor, Tahap 3: Domisili/Zonasi).
                </p>
            </div>
            <div class="surface-card">
                <span class="medal m1" style="margin-bottom:12px">3</span>
                <h3>Pengumuman &amp; Daftar Ulang</h3>
                <p style="font-size:14px;color:var(--muted);margin-top:8px">
                    Cetak bukti penerimaan dari portal SPMB Jatim dan hadir ke SMAN 1 Kota Mojokerto membawa berkas fisik asli untuk verifikasi daftar ulang tanpa biaya (gratis).
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
