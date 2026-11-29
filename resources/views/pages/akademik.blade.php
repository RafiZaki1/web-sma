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
            <ul class="list agenda" style="background:var(--paper);padding:12px 24px;border-radius:20px;border:1px solid var(--line)">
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
            @php $downloads = [
                ['title' => 'Kalender Pendidikan SMAN 1 Kota Mojokerto 2026/2027', 'meta' => ['PDF', '1.4 MB', 'Kurikulum'], 'href' => route('spmb'), 'label' => 'Unduh', 'type' => 'download'],
                ['title' => 'Brosur & Panduan Lengkap Jalur SPMB Jawa Timur 2027', 'meta' => ['PDF', '2.1 MB', 'Panitia SPMB'], 'href' => route('spmb'), 'label' => 'Lihat', 'type' => 'view'],
                ['title' => 'Buku Saku Tata Tertib & Budaya Adiwiyata Siswa', 'meta' => ['PDF', '980 KB', 'Kesiswaan'], 'href' => route('kesiswaan'), 'label' => 'Unduh', 'type' => 'download'],
            ]; @endphp
            <ul class="dl-list">
                @foreach($downloads as $doc)
                <li class="dl-item">
                    <span class="dl-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z"/><path d="M14 3v5h5M9 13h6M9 17h4"/></svg>
                    </span>
                    <div class="dl-text">
                        <h4>{{ $doc['title'] }}</h4>
                        <span>{{ implode(' • ', $doc['meta']) }}</span>
                    </div>
                    <a href="{{ $doc['href'] }}" class="dl-btn" aria-label="{{ $doc['label'] }} {{ $doc['title'] }}">
                        @if($doc['type'] === 'download')
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11m0 0-4-4m4 4 4-4M5 20h14"/></svg>
                        @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        @endif
                        <span>{{ $doc['label'] }}</span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
@endsection
