@extends('layouts.app')

@section('title', 'Kebijakan Privasi — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Cara website SMAN 1 Kota Mojokerto mengumpulkan, memakai, dan melindungi data pengunjung.')

@php($updated = '7 Desember 2026')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">Kebijakan Privasi</span>
        </nav>
        <h1>Kebijakan Privasi</h1>
        <p>Terakhir diperbarui {{ $updated }}. Kebijakan ini menjelaskan data apa yang dikumpulkan website SMAN 1 Kota Mojokerto, untuk apa, dan bagaimana kami menjaganya.</p>
    </div>
</div>

<section>
    <div class="wrap prose-page">
        <nav class="prose-toc" aria-label="Isi kebijakan">
            <ol>
                <li><a href="#data">Data yang kami kumpulkan</a></li>
                <li><a href="#tujuan">Tujuan penggunaan</a></li>
                <li><a href="#penyimpanan">Penyimpanan &amp; keamanan</a></li>
                <li><a href="#cookie">Cookie &amp; penyimpanan browser</a></li>
                <li><a href="#pihak-ketiga">Layanan pihak ketiga</a></li>
                <li><a href="#anak">Data siswa &amp; foto</a></li>
                <li><a href="#hak">Hak Anda</a></li>
                <li><a href="#kontak-privasi">Kontak</a></li>
            </ol>
        </nav>

        <div class="prose">
            <h2 id="data">1. Data yang kami kumpulkan</h2>
            <p>Website ini dapat dibuka tanpa mendaftar. Data pribadi hanya kami terima bila Anda mengisi formulir:</p>
            <ul>
                <li><b>Formulir kontak &amp; helpdesk SPMB:</b> nama, asal sekolah, email atau nomor WhatsApp, dan isi pertanyaan.</li>
                <li><b>Permohonan informasi (PPID):</b> nama, NIK (opsional), kontak, rincian dan tujuan permohonan.</li>
                <li><b>Pengaduan:</b> kategori, isi aduan, lampiran foto (opsional), serta nama dan kontak bila Anda tidak memilih anonim.</li>
                <li><b>Tracer study alumni:</b> nama, tahun lulus, status, institusi, kota, kontak (opsional), dan kesan.</li>
                <li><b>Laporan hoaks (Cek Fakta):</b> link, kategori, dan catatan (opsional), tanpa nama atau kontak. Bila kiriman ditolak penyaring, kami mencatat alasannya dan sidik acak (hash) alamat IP, bukan isi tulisan Anda.</li>
            </ul>
            <p>Saat Anda berkunjung, server juga mencatat data teknis standar seperti alamat IP dan jenis browser untuk keamanan dan pencegahan spam.</p>

            <h2 id="tujuan">2. Tujuan penggunaan</h2>
            <p>Data dipakai hanya untuk menjawab pertanyaan, memproses permohonan informasi, menindaklanjuti aduan, dan memetakan perjalanan lulusan. Kami tidak menjual atau menyewakan data Anda, dan tidak memakainya untuk iklan.</p>

            <h2 id="penyimpanan">3. Penyimpanan &amp; keamanan</h2>
            <p>Data formulir disimpan di server sekolah dan hanya dapat dibuka petugas yang berwenang melalui panel admin yang dilindungi kata sandi. Lampiran pengaduan disimpan terpisah dan tidak dapat diakses publik. Koneksi ke website memakai HTTPS. Data disimpan selama diperlukan untuk layanan terkait, lalu dihapus atau dianonimkan.</p>

            <h2 id="cookie">4. Cookie &amp; penyimpanan browser</h2>
            <p>Website memakai cookie sesi yang diperlukan agar formulir aman (perlindungan CSRF). Pilihan mode terang atau gelap disimpan di browser Anda (localStorage) dan tidak dikirim ke server. Kami tidak memasang cookie pelacak atau iklan.</p>

            <h2 id="pihak-ketiga">5. Layanan pihak ketiga</h2>
            <p>Beberapa fitur memakai layanan luar yang memiliki kebijakan privasinya sendiri: peta Google Maps di halaman kontak, tautan ke WhatsApp, portal spmbjatim.net, dan media sosial sekolah. Data hanya berpindah ke layanan tersebut bila Anda menekan tautannya. Pengecualiannya formulir Cek Fakta: link yang Anda laporkan dapat diperiksa lewat Google Safe Browsing, dan bila pemeriksa otomatis diaktifkan sekolah, teks catatannya (tanpa link dan tanpa identitas) dikirim ke Google Gemini untuk menyaring kata kasar. Jangan menulis data pribadi di kolom catatan.</p>

            <h2 id="anak">6. Data siswa &amp; foto</h2>
            <p>Foto kegiatan dan nama siswa berprestasi hanya ditampilkan dengan persetujuan sekolah dan orang tua/wali. Bila Anda keberatan dengan foto atau nama yang tampil, hubungi kami dan kami akan menurunkannya.</p>

            <h2 id="hak">7. Hak Anda</h2>
            <p>Sesuai Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi, Anda berhak meminta akses, perbaikan, atau penghapusan data pribadi yang Anda kirim melalui website ini.</p>

            <h2 id="kontak-privasi">8. Kontak</h2>
            <p>Pertanyaan tentang privasi dapat dikirim ke <a href="mailto:{{ $stats['email'] }}">{{ $stats['email'] }}</a>, WhatsApp <a href="{{ \App\Support\Sekolah::waUrl() }}" target="_blank" rel="noopener">{{ $stats['whatsapp_display'] }}</a>, atau langsung ke kantor Tata Usaha, {{ $stats['office_hours'] }}.</p>
        </div>
    </div>
</section>
@endsection
