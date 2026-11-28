@extends('layouts.app')

@section('title', 'Akademik, Layanan Digital & Kalender — SMAN 1 Kota Mojokerto')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span>Akademik</span>
        </div>
        <h1>Akademik &amp; Layanan Digital</h1>
        <p>Ekosistem pembelajaran Kurikulum Merdeka, portal ujian berbasis komputer (CBT), kalender akademik semester, dan dokumen unduhan.</p>
    </div>
</div>

<section id="layanan">
    <div class="wrap">
        <div class="head">
            <div>
                <h2>Portal Pembelajaran &amp; Asesmen</h2>
                <p class="lead">Akses terpadu untuk siswa dan guru SMAN 1 Kota Mojokerto.</p>
            </div>
        </div>

        <div class="grid-3">
            <div class="surface-card">
                <span class="src">LMS Smansa</span>
                <h3 style="margin-top:12px">E-Learning &amp; Modul Digital</h3>
                <p style="color:var(--muted);margin-top:8px;font-size:15px">
                    Akses materi ajar harian, pengumpulan tugas terstruktur, dan diskusi mata pelajaran kelas X, XI, dan XII.
                </p>
                <a href="#kalender" class="btn btn-ink" style="margin-top:18px;width:100%">Masuk E-Learning</a>
            </div>

            <div class="surface-card" id="cbt">
                <span class="src">Asesmen Digital</span>
                <h3 style="margin-top:12px">Ruang Ujian CBT &amp; Simulasi TKA</h3>
                <p style="color:var(--muted);margin-top:8px;font-size:15px">
                    Portal Penilaian Akhir Semester (PAS), Asesmen Nasional (ANBK), dan tryout UTBK-SNBT kelas XII.
                </p>
                <a href="#kalender" class="btn btn-sun" style="margin-top:18px;width:100%">Buka Portal CBT</a>
            </div>

            <div class="surface-card">
                <span class="pill-leaf">Rumah Pendidikan</span>
                <h3 style="margin-top:12px">Klinik PTN &amp; Konseling Karir</h3>
                <p style="color:var(--muted);margin-top:8px;font-size:15px">
                    Pemetaan minat bakat sejak kelas X dan pendampingan pemilihan program studi SNBP/SNBT oleh tim BK Smansa.
                </p>
                <a href="{{ route('kontak') }}" class="btn btn-outline" style="margin-top:18px;width:100%">Jadwalkan Konsultasi BK</a>
            </div>
        </div>
    </div>
</section>

<section id="kalender" style="background:var(--sky)">
    <div class="wrap two">
        <div>
            <div class="head">
                <div>
                    <h2>Agenda &amp; Kalender Akademik</h2>
                    <p class="lead">Jadwal kegiatan resmi Tahun Ajaran 2026/2027.</p>
                </div>
            </div>
            <ul class="list agenda" style="background:#fff;padding:12px 24px;border-radius:20px;border:1px solid var(--line)">
                @foreach($agendas as $agenda)
                <li>
                    <div class="day">
                        <strong>{{ $agenda->event_date->format('d') }}</strong>
                        <small>{{ $agenda->event_date->translatedFormat('M') }}</small>
                    </div>
                    <div>
                        <div style="display:flex;gap:8px;align-items:center;margin-bottom:2px">
                            <b>{{ $agenda->title }}</b>
                            <span class="level">{{ $agenda->category }}</span>
                        </div>
                        <span>{{ $agenda->time_range }} &bull; {{ $agenda->location }}</span>
                        @if($agenda->description)
                        <p style="font-size:13px;color:var(--muted);margin-top:4px">{{ $agenda->description }}</p>
                        @endif
                    </div>
                </li>
                @endforeach
            </ul>
        </div>

        <div id="unduhan">
            <div class="head">
                <div>
                    <h2>Pusat Unduhan</h2>
                    <p class="lead">Dokumen resmi akademik dan panduan siswa.</p>
                </div>
            </div>
            <div style="display:grid;gap:14px">
                <div class="surface-card" style="background:#fff;padding:18px 20px;display:flex;justify-content:space-between;align-items:center;gap:12px">
                    <div>
                        <h4 style="font-size:16px">Kalender Pendidikan SMAN 1 Kota Mojokerto 2026/2027</h4>
                        <span style="font-size:13px;color:var(--muted)">PDF &bull; 1.4 MB &bull; Kurikulum</span>
                    </div>
                    <a href="{{ route('spmb') }}" class="pill-btn active">Unduh</a>
                </div>
                <div class="surface-card" style="background:#fff;padding:18px 20px;display:flex;justify-content:space-between;align-items:center;gap:12px">
                    <div>
                        <h4 style="font-size:16px">Brosur &amp; Panduan Lengkap Jalur SPMB Jawa Timur 2027</h4>
                        <span style="font-size:13px;color:var(--muted)">PDF &bull; 2.1 MB &bull; Panitia SPMB</span>
                    </div>
                    <a href="{{ route('spmb') }}" class="pill-btn active">Lihat Info</a>
                </div>
                <div class="surface-card" style="background:#fff;padding:18px 20px;display:flex;justify-content:space-between;align-items:center;gap:12px">
                    <div>
                        <h4 style="font-size:16px">Buku Saku Tata Tertib &amp; Budaya Adiwiyata Siswa</h4>
                        <span style="font-size:13px;color:var(--muted)">PDF &bull; 980 KB &bull; Kesiswaan</span>
                    </div>
                    <a href="{{ route('kesiswaan') }}" class="pill-btn active">Unduh</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
