@extends('layouts.app')

@section('title', 'Pengaduan & Aspirasi — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Sampaikan pengaduan atau aspirasi tentang layanan, sarana prasarana, akademik, atau perundungan di SMAN 1 Kota Mojokerto. Boleh anonim.')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">Pengaduan &amp; Aspirasi</span>
        </nav>
        <h1>Pengaduan &amp; Aspirasi</h1>
        @if($isPrototype ?? false)
        <p>Pratinjau halaman layanan pengaduan. <strong>Prototipe ini tidak menerima atau memproses laporan apa pun.</strong></p>
        @else
        <p>Sampaikan keluhan, laporan, atau saran untuk SMAN 1 Kota Mojokerto. Anda boleh mengirim tanpa nama. Setiap aduan mendapat nomor tiket untuk memantau tindak lanjutnya.</p>
        @endif
    </div>
</div>

<section>
    <div class="wrap two" style="align-items:start">
        <form method="post" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data" class="surface-card public-form" novalidate>
            @csrf
            <h2 style="font-size:24px;margin-bottom:14px">Kirim aduan</h2>
            @include('partials.form-status')
            @include('partials.form-honeypot')

            <fieldset class="proto-fieldset" @disabled($readOnly)>
            @include('partials.field', ['name' => 'category', 'label' => 'Kategori *', 'type' => 'select', 'required' => true, 'options' => \App\Models\Complaint::CATEGORIES])
            @include('partials.field', ['name' => 'body', 'label' => 'Isi aduan *', 'type' => 'textarea', 'required' => true, 'max' => 5000, 'rows' => 6, 'hint' => 'Ceritakan apa yang terjadi, kapan, dan di mana. Hindari menuliskan data pribadi orang lain.'])

            @if($uploadsEnabled)
            <div class="form-group">
                <label for="f-attachment">Lampiran foto (opsional)</label>
                <input id="f-attachment" type="file" name="attachment" accept="image/jpeg,image/png,image/webp" class="form-input" aria-describedby="f-attachment-hint @error('attachment') f-attachment-err @enderror" @error('attachment') aria-invalid="true" @enderror>
                <small id="f-attachment-hint" class="field-hint">JPG, PNG, atau WebP, maks. 3 MB. Lampiran hanya dapat dibuka petugas sekolah.</small>
                @error('attachment')<small id="f-attachment-err" class="field-error">{{ $message }}</small>@enderror
            </div>
            @endif

            <div class="form-group form-check">
                <input id="f-anon" type="checkbox" name="is_anonymous" value="1" @checked(old('is_anonymous')) data-toggle-target="#identity-fields">
                <label for="f-anon">Kirim sebagai anonim (nama dan kontak tidak disimpan)</label>
            </div>

            <div id="identity-fields">
                @include('partials.field', ['name' => 'name', 'label' => 'Nama (opsional)', 'autocomplete' => 'name', 'max' => 120])
                @include('partials.field', ['name' => 'contact', 'label' => 'Email atau WhatsApp (opsional)', 'autocomplete' => 'email', 'max' => 150, 'hint' => 'Isi bila ingin dihubungi untuk tindak lanjut.'])
            </div>

            <button type="submit" class="btn btn-ink" @disabled($readOnly)>Kirim aduan</button>
            </fieldset>
        </form>

        <aside style="display:grid;gap:20px">
            <div class="surface-card" id="status">
                <h2 style="font-size:22px">Cek status aduan</h2>
                @if($isPrototype ?? false)
                <p class="muted-note" style="margin-top:8px">Pencarian tiket tidak aktif pada mode prototipe karena sistem ini belum menerima laporan.</p>
                @else
                <form method="get" action="{{ route('pengaduan') }}#status" class="inline-form" role="search">
                    <label for="f-tiket" class="sr-only">Nomor tiket</label>
                    <input id="f-tiket" type="text" name="tiket" class="form-input" placeholder="Contoh: ADU-2611-ABC234" value="{{ $lookup['ticket'] ?? '' }}" autocomplete="off" maxlength="30">
                    <button type="submit" class="btn btn-outline">Cek</button>
                </form>
                @if($lookup)
                    <div class="lookup-result" role="status">
                        @if($lookup['item'])
                            <p><b>{{ $lookup['item']->ticket }}</b> &middot; {{ $lookup['item']->categoryLabel() }}</p>
                            <p>Status: <span class="status-pill">{{ $lookup['item']->status }}</span></p>
                            <p class="muted-note">Dikirim {{ $lookup['item']->created_at->translatedFormat('d F Y') }}, diperbarui {{ $lookup['item']->updated_at->translatedFormat('d F Y') }}.</p>
                        @else
                            <p>Nomor tiket <b>{{ $lookup['ticket'] }}</b> tidak ditemukan. Periksa kembali penulisannya.</p>
                        @endif
                    </div>
                @endif
                @endif
            </div>

            <div class="surface-card">
                <span class="pill-leaf">Perundungan</span>
                <h3 style="margin-top:10px">Butuh bantuan segera?</h3>
                @if($isPrototype ?? false)
                <p style="color:var(--muted);margin-top:6px;font-size:15px">
                    Prototipe ini tidak menerima laporan. Untuk kasus perundungan atau keadaan mendesak, segera hubungi <b>guru BK</b>, <b>wali kelas</b>, atau <b>orang dewasa tepercaya</b> (orang tua/wali) secara langsung.
                </p>
                <a href="{{ \App\Support\Sekolah::officialSiteUrl() }}" target="_blank" rel="noopener" class="btn btn-outline" style="margin-top:12px">Kunjungi situs resmi sekolah &nearr;</a>
                @else
                <p style="color:var(--muted);margin-top:6px;font-size:15px">Untuk kasus perundungan atau keadaan mendesak, hubungi guru BK, wali kelas, orang dewasa tepercaya, atau WhatsApp layanan sekolah.</p>
                <a href="https://wa.me/{{ $stats['whatsapp_number'] }}" target="_blank" rel="noopener" class="btn btn-sun" style="margin-top:12px">WhatsApp {{ $stats['whatsapp_display'] }}</a>
                @endif
            </div>

            <div class="surface-card">
                <h3>Permohonan informasi publik?</h3>
                <p style="color:var(--muted);margin-top:6px;font-size:15px">Permintaan dokumen atau data sekolah diajukan lewat PPID.</p>
                <a href="{{ route('ppid') }}#permohonan" class="btn btn-outline" style="margin-top:12px">Ke halaman PPID</a>
            </div>
        </aside>
    </div>
</section>
@endsection
