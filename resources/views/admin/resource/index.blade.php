@extends('admin.layout')

@section('title', $def['label'])

@php
    $statusVariant = [
        'Baru' => 'red',
        'Diterima' => 'red',
        'Ditolak' => 'red',
        'Diverifikasi' => 'blue',
        'Ditelaah' => 'blue',
        'Diproses' => 'blue',
        'Ditindaklanjuti' => 'blue',
        'Selesai' => 'green',
    ];
    $subtitles = [
        'menu' => 'Nama dan susunan menu di header website. Menghapus menu utama ikut menghapus submenunya.',
        'faq' => 'Pertanyaan yang sering diajukan pengunjung pada halaman FAQ.',
        'kotak-pertanyaan' => 'Pertanyaan dan masukan yang dikirim pengunjung melalui halaman Kotak Pertanyaan.',
        'prestasi' => 'Daftar juara lomba siswa yang tampil di papan prestasi.',
        'pengumuman' => 'Papan pengumuman resmi sekolah (misalnya parenting, jadwal libur, surat edaran) — terpisah dari Berita.',
        'guru' => 'Kartu pendidik di halaman Guru & Tendik.',
        'agenda' => 'Kegiatan sekolah yang tampil di kalender beranda.',
        'slider-hero' => 'Foto latar belakang beranda. Jika lebih dari satu aktif, otomatis tampil sebagai carousel geser.',
        'galeri' => 'Foto kegiatan untuk galeri di beranda dan halaman Berita.',
        'sarpras' => 'Daftar ruang kelas, laboratorium, dan fasilitas di halaman Sarana & Prasarana.',
        'struktur' => 'Bagan struktur organisasi sekolah di halaman Profil.',
        'sejarah' => 'Garis waktu sejarah SMAN 1 Kota Mojokerto di halaman Profil.',
        'layanan-alumni' => 'Daftar layanan administrasi alumni (legalisir, ijazah, surat keterangan) di halaman Layanan Alumni.',
        'dokumen' => 'Berkas resmi sekolah untuk pusat unduhan dan program terkait.',
        'ekskul' => 'Ekstrakurikuler resmi beserta jadwal dan pembina.',
        'jalur-spmb' => 'Jalur penerimaan, kuota, dan persyaratan SPMB.',
        'inbox-spmb' => 'Pertanyaan calon siswa dan orang tua dari formulir SPMB.',
        'ppid-masuk' => 'Permohonan informasi publik yang diajukan lewat formulir PPID.',
        'pengaduan' => 'Laporan dan aspirasi yang masuk dari masyarakat atau siswa.',
        'tracer-study' => 'Data penelusuran alumni SMAN 1 Kota Mojokerto.',
    ];
@endphp

@section('content')
<div class="stack">
    <div class="pagetitle">
        <div>
            <h1 class="pagetitle__title">{{ $def['label'] }}</h1>
            @isset($subtitles[$def['key']])<p class="pagetitle__subtitle">{{ $subtitles[$def['key']] }}</p>@endisset
        </div>
        @if($def['creatable'])
            <div class="pagetitle__action" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                @if($def['key'] === 'guru')
                    @php $zoomOn = \App\Models\Setting::guruZoomEnabled(); @endphp
                    <span class="badge badge--{{ $zoomOn ? 'green' : 'gray' }}">Kaca Pembesar: {{ $zoomOn ? 'Aktif' : 'Nonaktif' }}</span>
                    <form method="POST" action="{{ route('admin.guru-zoom.toggle') }}" style="margin:0">
                        @csrf @method('PATCH')
                        <input type="hidden" name="guru_zoom_enabled" value="{{ $zoomOn ? '0' : '1' }}">
                        <button type="submit" class="adm-btn adm-btn--ghost">
                            {{ $zoomOn ? 'Nonaktifkan Kaca Pembesar' : 'Aktifkan Kaca Pembesar' }}
                        </button>
                    </form>
                @endif
                <a href="{{ route('admin.resource.create', $def['key']) }}" class="adm-btn adm-btn--normal"><x-admin.icon name="plus" :size="18" />Tambah {{ $def['singular'] }}</a>
            </div>
        @elseif($def['key'] === 'ppid-masuk')
            @php $ppidOn = \App\Models\Setting::ppidEnabled(); @endphp
            <div class="pagetitle__action" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <span class="badge badge--{{ $ppidOn ? 'green' : 'gray' }}">Halaman PPID: {{ $ppidOn ? 'Aktif' : 'Nonaktif' }}</span>
                <form method="POST" action="{{ route('admin.ppid.toggle') }}" style="margin:0">
                    @csrf @method('PATCH')
                    <input type="hidden" name="show_ppid" value="{{ $ppidOn ? '0' : '1' }}">
                    <button type="submit" class="adm-btn {{ $ppidOn ? 'adm-btn--ghost' : 'adm-btn--normal' }}">
                        {{ $ppidOn ? 'Nonaktifkan PPID' : 'Aktifkan PPID' }}
                    </button>
                </form>
            </div>
        @endif
    </div>

    <section class="app-card tablelist">
        <form method="GET" class="tablelist__toolbar">
            <div class="tablelist__filters">
                <div class="search-wrap">
                    <x-admin.icon name="search" :size="18" />
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari {{ strtolower($def['label']) }}…" aria-label="Cari {{ $def['label'] }}">
                </div>
                <button class="adm-btn adm-btn--ghost" type="submit">Cari</button>
            </div>
            <span class="tablelist__count">{{ $items->total() }} data</span>
        </form>

        <div class="tablelist__scroll">
            <table>
                <thead>
                    <tr>
                        @foreach($def['columns'] as $col => $heading)<th>{{ $heading }}</th>@endforeach
                        <th><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($items as $item)
                    <tr>
                        @foreach($def['columns'] as $col => $heading)
                            @php $val = $item->{$col}; @endphp
                            <td>
                                @if(($def['fields'][$col]['type'] ?? null) === 'image')
                                    @if($val)<img class="thumb" src="{{ $val }}" alt="" loading="lazy">@else<span class="muted">—</span>@endif
                                @elseif($val instanceof \DateTimeInterface)
                                    <span class="num" style="white-space:nowrap">{{ $val->translatedFormat('d M Y') }}</span>
                                @elseif($col === 'status' && ($def['fields']['status']['type'] ?? null) === 'select')
                                    <form method="POST" action="{{ route('admin.resource.status', [$def['key'], $item->id]) }}" style="margin:0">
                                        @csrf @method('PATCH')
                                        <select name="status" class="status-select status-select--{{ $statusVariant[$val] ?? 'gray' }}" aria-label="Ubah status" onchange="this.form.submit()">
                                            @foreach($def['fields']['status']['options'] as $optVal => $optLabel)
                                                <option value="{{ $optVal }}" @selected((string) $val === (string) $optVal)>{{ $optLabel }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                @elseif($col === 'status')
                                    <span class="badge badge--{{ $statusVariant[$val] ?? 'gray' }}">{{ $val }}</span>
                                @elseif($col === 'is_active' && ($def['fields']['is_active']['type'] ?? null) === 'select')
                                    <form method="POST" action="{{ route('admin.resource.status', [$def['key'], $item->id]) }}" style="margin:0">
                                        @csrf @method('PATCH')
                                        <select name="is_active" class="status-select status-select--{{ $val ? 'green' : 'gray' }}" aria-label="Ubah status aktif" onchange="this.form.submit()">
                                            <option value="1" @selected((bool) $val)>Aktif</option>
                                            <option value="0" @selected(! (bool) $val)>Nonaktif</option>
                                        </select>
                                    </form>
                                @elseif(in_array($col, ['is_active', 'is_published'], true))
                                    <span class="badge badge--{{ $val ? 'green' : 'gray' }}">{{ $val ? 'Tampil' : 'Disembunyikan' }}</span>
                                @elseif($col === 'section' && isset($def['fields']['section']['options'][$val]))
                                    <span class="badge badge--blue">{{ $def['fields']['section']['options'][$val] }}</span>
                                @elseif(in_array($col, ['category', 'level']))
                                    <span class="badge badge--blue">{{ $val }}</span>
                                @elseif($loop->first)
                                    <span class="tablelist__title">{{ \Illuminate\Support\Str::limit((string) $val, 70) }}</span>
                                @else
                                    {{ \Illuminate\Support\Str::limit((string) $val, 70) }}
                                @endif
                            </td>
                        @endforeach
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('admin.resource.edit', [$def['key'], $item->id]) }}" class="adm-icon-btn"
                                   aria-label="{{ $def['creatable'] ? 'Ubah' : 'Buka' }}" title="{{ $def['creatable'] ? 'Ubah' : 'Buka' }}">
                                    <x-admin.icon :name="$def['creatable'] ? 'pencil' : 'eye'" :size="18" />
                                </a>
                                <form method="POST" action="{{ route('admin.resource.destroy', [$def['key'], $item->id]) }}" onsubmit="return confirm('Hapus data ini? Tindakan ini tidak bisa dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button class="adm-icon-btn adm-icon-btn--danger" type="submit" aria-label="Hapus" title="Hapus"><x-admin.icon name="trash" :size="18" /></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($def['columns']) + 1 }}" class="tablelist__empty">Belum ada data{{ $def['creatable'] ? '. Tambahkan data pertama dengan tombol di atas.' : '.' }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())<div class="tablelist__foot">{{ $items->links('admin.partials.pagination') }}</div>@endif
    </section>
</div>
@endsection
