@extends('layouts.app')

@section('title', 'Demo Panel Admin — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Simulasi panel admin: cara staf sekolah menambah berita, mengubah agenda, dan mengunggah dokumen tanpa keahlian teknis.')
@section('meta_robots', 'noindex, follow')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <a href="{{ route('proposal') }}">Tentang Proposal</a> &rsaquo; <span aria-current="page">Demo Panel Admin</span>
        </nav>
        <h1>Mengelola website semudah mengisi formulir</h1>
        <p>Coba sendiri bagaimana staf humas atau TU menulis berita, memperbarui agenda, dan mengunggah dokumen. Hasilnya langsung tampil di halaman publik.</p>
    </div>
</div>

<section class="admin-demo-section">
    <div class="wrap">
        <ol class="demo-steps" aria-label="Yang bisa dicoba">
            <li><b>Tulis berita</b><span>Isi judul dan ringkasan, unggah foto, lihat pratinjaunya langsung.</span></li>
            <li><b>Ubah agenda</b><span>Tambah kegiatan atau geser tanggal; kalender di situs ikut berubah.</span></li>
            <li><b>Unggah dokumen</b><span>Seret file PDF; ukuran dan tanggal tercatat otomatis.</span></li>
        </ol>

        <div
            id="vue-admin-demo"
            data-prop-initial-news='@json($demoNews)'
            data-prop-initial-agendas='@json($demoAgendas)'
            data-prop-initial-documents='@json($demoDocuments)'
        >
            <div class="empty-state">
                <span class="spinner spinner-dark" aria-hidden="true"></span>
                <p><b>Memuat panel admin demo…</b> Bila tidak muncul, pastikan JavaScript di browser aktif.</p>
            </div>
        </div>
    </div>
</section>
@endsection
