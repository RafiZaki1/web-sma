@extends('layouts.app')

@section('title', 'Kontak, Lokasi & Layanan PPID — SMAN 1 Kota Mojokerto')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span>Kontak &amp; Lokasi</span>
        </div>
        <h1>Hubungi SMAN 1 Kota Mojokerto</h1>
        <p>Informasi layanan tata usaha, PPID, pengaduan masyarakat, dan peta lokasi kampus Smansa.</p>
    </div>
</div>

<section>
    <div class="wrap two">
        <div style="display:grid;gap:20px;align-content:start">
            <div class="surface-card">
                <span class="src">Kantor Tata Usaha &amp; Humas</span>
                <h3 style="margin-top:10px">Informasi Kontak Resmi</h3>
                <ul class="list" style="margin-top:14px">
                    <li style="grid-template-columns:140px 1fr"><span>Alamat</span><b>{{ $stats['address'] }}</b></li>
                    <li style="grid-template-columns:140px 1fr"><span>WhatsApp Layanan</span><b><a href="https://wa.me/{{ $stats['whatsapp_number'] }}" style="color:var(--ink-2)">{{ $stats['whatsapp_display'] }}</a></b></li>
                    <li style="grid-template-columns:140px 1fr"><span>Jam Pelayanan</span><b>{{ $stats['office_hours'] }}</b></li>
                    <li style="grid-template-columns:140px 1fr"><span>NPSN</span><b>{{ $stats['npsn'] }}</b></li>
                </ul>
                <div style="margin-top:18px;display:flex;gap:12px;flex-wrap:wrap">
                    <a href="https://wa.me/{{ $stats['whatsapp_number'] }}" target="_blank" rel="noopener" class="btn btn-sun">Chat WhatsApp Humas</a>
                    <a href="{{ route('spmb') }}" class="btn btn-outline">Helpdesk SPMB 2027</a>
                </div>
            </div>

            <div class="surface-card" style="height:320px;padding:0;overflow:hidden">
                <iframe
                    title="Peta Lokasi SMAN 1 Kota Mojokerto"
                    src="https://www.google.com/maps?q=SMAN+1+Kota+Mojokerto&output=embed"
                    style="width:100%;height:100%;border:0"
                    loading="lazy"
                ></iframe>
            </div>
        </div>

        <div>
            <div class="surface-card">
                <span class="pill-leaf">PPID &amp; Aspirasi</span>
                <h3 style="margin-top:10px">Layanan Permohonan Informasi &amp; Konsultasi</h3>
                <p style="font-size:14px;color:var(--muted);margin-top:6px;margin-bottom:16px">
                    Untuk pertanyaan seputar pendaftaran siswa baru, legalisir ijazah alumni, atau permohonan informasi publik, silakan gunakan formulir di halaman SPMB atau hubungi kanal WhatsApp resmi kami.
                </p>
                <div style="padding:18px;border-radius:16px;background:var(--sky);display:grid;gap:10px;font-size:14px">
                    <b>Standar Layanan Tanpa Pungutan (Gratis)</b>
                    <p style="color:var(--muted)">
                        Seluruh layanan informasi pendaftaran SPMB, verifikasi PIN, dan daftar ulang di SMAN 1 Kota Mojokerto tidak dipungut biaya.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
