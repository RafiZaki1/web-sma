@extends('layouts.app')

@section('title', 'PPID & Informasi Publik — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Layanan Pejabat Pengelola Informasi dan Dokumentasi (PPID) SMAN 1 Kota Mojokerto: daftar informasi publik, alur dan formulir permohonan informasi.')

@php
    $tabs = [
        'ppid_berkala' => ['Informasi Berkala', 'Diumumkan rutin, sekurang-kurangnya setiap enam bulan.'],
        'ppid_serta_merta' => ['Informasi Serta Merta', 'Diumumkan segera karena menyangkut hajat hidup orang banyak dan ketertiban umum.'],
        'ppid_setiap_saat' => ['Informasi Tersedia Setiap Saat', 'Dapat diminta kapan saja melalui permohonan informasi.'],
    ];
    $steps = [
        ['Ajukan permohonan', 'Isi formulir di bawah atau datang ke kantor TU.'],
        ['Verifikasi', 'Petugas PPID memeriksa kelengkapan permohonan.'],
        ['Diproses', 'Paling lambat 10 hari kerja, dapat diperpanjang 7 hari kerja dengan pemberitahuan.'],
        ['Diterima atau keberatan', 'Informasi dikirim kepada Anda. Bila tidak puas, Anda berhak mengajukan keberatan.'],
    ];
    $dindik = \App\Support\Sekolah::value('layanan_digital.ppid_dindik_url');
@endphp

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">PPID &amp; Informasi Publik</span>
        </nav>
        <h1>PPID &amp; Informasi Publik</h1>
        <p>Sebagai badan publik, SMAN 1 Kota Mojokerto membuka akses informasi bagi masyarakat sesuai Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik.</p>
    </div>
</div>

<section>
    <div class="wrap two" style="align-items:start">
        <div>
            <div class="head">
                <div>
                    <h2>Daftar Informasi Publik</h2>
                    <p class="lead">Dokumen dapat diunduh langsung. Informasi lain yang belum tercantum bisa diminta lewat formulir permohonan di bawah.</p>
                </div>
            </div>

            <div class="tabs" data-tabs>
                <div class="tab-list" role="tablist" aria-label="Kategori informasi publik" hidden>
                    @foreach($tabs as $key => [$label])
                    <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" @unless($loop->first) tabindex="-1" @endunless>{{ $label }}</button>
                    @endforeach
                </div>
                @foreach($tabs as $key => [$label, $desc])
                <div class="tab-panel" role="tabpanel" id="panel-{{ $key }}" aria-labelledby="tab-{{ $key }}">
                    <h3 class="tab-panel-title">{{ $label }}</h3>
                    <p class="muted-note" style="margin-bottom:12px">{{ $desc }}</p>
                    @include('partials.document-list', ['documents' => $documents[$key] ?? collect()])
                </div>
                @endforeach
            </div>
        </div>

        <aside style="display:grid;gap:20px">
            <div class="surface-card">
                <span class="pill-leaf">Maklumat layanan</span>
                <h3 style="margin-top:10px">Gratis, tanpa pungutan</h3>
                <p style="color:var(--muted);margin-top:6px;font-size:15px">Seluruh layanan informasi publik dan pendaftaran di SMAN 1 Kota Mojokerto tidak dipungut biaya.</p>
            </div>
            <div class="surface-card">
                <h3>Dasar hukum</h3>
                <ul class="plain-list">
                    <li>UU No. 14 Tahun 2008 tentang Keterbukaan Informasi Publik</li>
                    <li>Peraturan Komisi Informasi No. 1 Tahun 2021 tentang Standar Layanan Informasi Publik</li>
                </ul>
                @if($dindik)
                <a href="{{ $dindik }}" target="_blank" rel="noopener" class="btn btn-outline" style="margin-top:14px">PPID Dinas Pendidikan Jatim &nearr;</a>
                @endif
            </div>
        </aside>
    </div>
</section>

<section style="background:var(--sky)">
    <div class="wrap">
        <div class="head"><div><h2>Alur permohonan informasi</h2></div></div>
        <ol class="stepper" data-ppid-stepper>
            @foreach($steps as [$title, $text])
            <li><span class="stepper-num" aria-hidden="true">{{ $loop->iteration }}</span><div><b>{{ $title }}</b><p>{{ $text }}</p></div></li>
            @endforeach
        </ol>

        <div style="max-width:760px;margin:28px auto 0">
            @include('partials.ticket-tracker', [
                'jenis' => 'ppid',
                'actionUrl' => route('ppid'),
                'heading' => 'Lacak status permohonan PPID',
                'subtitle' => 'Masukkan nomor tiket Anda. Status otomatis diperbarui saat petugas mengubah proses di panel admin.',
                'placeholder' => 'Contoh: PPID-2612-ABC23',
                'stepperSelector' => '[data-ppid-stepper]',
                'lookup' => $lookup ?? null,
                'readOnly' => $readOnly,
            ])
        </div>
    </div>
</section>

<section id="permohonan">
    <div class="wrap" style="max-width:760px">
        <div class="head"><div>
            <h2>Formulir permohonan informasi</h2>
            <p class="lead">Kolom bertanda * wajib diisi. Data pribadi hanya dipakai untuk menjawab permohonan Anda.</p>
        </div></div>

        <form method="post" action="{{ route('ppid.store') }}" class="surface-card public-form" novalidate data-require-one="email,whatsapp"
              @if($readOnly) data-demo-form data-ref-prefix="PPID" data-success-title="Permohonan informasi terkirim" data-success-msg="Permohonan Anda sudah kami terima. Jawaban paling lambat 10 hari kerja melalui email atau WhatsApp yang Anda cantumkan." @endif>
            @csrf
            @include('partials.form-status')
            @include('partials.form-honeypot')

            @include('partials.field', ['name' => 'name', 'label' => 'Nama lengkap *', 'autocomplete' => 'name', 'required' => true, 'max' => 120])
            @include('partials.field', ['name' => 'nik', 'label' => 'NIK (opsional)', 'autocomplete' => 'off', 'inputmode' => 'numeric', 'max' => 16, 'pattern' => '[0-9]{16}', 'patternMessage' => 'NIK harus 16 digit angka.', 'hint' => '16 digit sesuai KTP.'])
            <div class="form-row">
                @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'email', 'max' => 150])
                @include('partials.field', ['name' => 'whatsapp', 'label' => 'Nomor WhatsApp', 'type' => 'tel', 'autocomplete' => 'tel', 'inputmode' => 'tel', 'max' => 30, 'pattern' => '[0-9+\-\s]{8,30}', 'patternMessage' => 'Nomor WhatsApp hanya berisi angka, mis. 081234567890.'])
            </div>
            <p class="muted-note" style="margin:-6px 0 12px">Isi minimal salah satu: email atau WhatsApp.</p>
            @include('partials.field', ['name' => 'details', 'label' => 'Rincian informasi yang dibutuhkan *', 'type' => 'textarea', 'required' => true, 'max' => 3000])
            @include('partials.field', ['name' => 'purpose', 'label' => 'Tujuan penggunaan informasi *', 'type' => 'textarea', 'required' => true, 'max' => 1000, 'rows' => 3])

            <button type="submit" class="btn btn-ink">Kirim permohonan</button>
        </form>
    </div>
</section>
@endsection
