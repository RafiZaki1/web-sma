@extends('admin.layout')

@section('title', 'Cek Kelulusan')

@section('content')
<div class="stack">
    <div class="pagetitle">
        <div>
            <h1 class="pagetitle__title">Cek Kelulusan Sekolah</h1>
            <p class="pagetitle__subtitle">Atur status aktif (ON/OFF) di halaman Pengumuman dan unggah daftar kelulusan siswa dari Excel, CSV, atau PDF.</p>
        </div>
        <div class="pagetitle__action">
            <a href="{{ route('admin.kelulusan.template') }}" class="adm-btn adm-btn--ghost">
                <x-admin.icon name="file" :size="18" />Unduh contoh CSV
            </a>
            @if($enabled)
                <a href="{{ route('pengumuman') }}#kelulusan" target="_blank" rel="noopener" class="adm-btn adm-btn--normal">
                    <x-admin.icon name="external" :size="18" />Lihat di Pengumuman
                </a>
            @endif
        </div>
    </div>

    <!-- Ringkasan Cepat -->
    <ul class="kpis" style="grid-template-columns:repeat(auto-fit,minmax(190px,1fr))">
        <li class="app-card kpi">
            <span class="kpi__icon {{ $isScheduled ? 'tone-sun' : ($enabled ? 'tone-leaf' : 'tone-red') }}"><x-admin.icon name="check" :size="20" /></span>
            <span class="kpi__value">{{ $isScheduled ? 'TERJADWAL' : ($enabled ? 'AKTIF' : 'NONAKTIF') }}</span>
            <span class="kpi__label">{{ $isScheduled ? 'Buka '.$openAtLabel : 'Status di Pengumuman' }}</span>
        </li>
        <li class="app-card kpi">
            <span class="kpi__icon tone-blue"><x-admin.icon name="users" :size="20" /></span>
            <span class="kpi__value num">{{ number_format($totalCount) }}</span>
            <span class="kpi__label">Total Data Siswa</span>
        </li>
        <li class="app-card kpi">
            <span class="kpi__icon tone-leaf"><x-admin.icon name="trophy" :size="20" /></span>
            <span class="kpi__value num">{{ number_format($passedCount) }}</span>
            <span class="kpi__label">Dinyatakan Lulus</span>
        </li>
        <li class="app-card kpi">
            <span class="kpi__icon tone-sun"><x-admin.icon name="alert" :size="20" /></span>
            <span class="kpi__value num">{{ number_format($otherCount) }}</span>
            <span class="kpi__label">Tidak Lulus / Lainnya</span>
        </li>
    </ul>

    <!-- Pengaturan & Unggah File (Sejajar 2 Kolom) -->
    <div class="grid2" style="gap:20px;align-items:stretch">
        <form method="POST" action="{{ route('admin.kelulusan.settings') }}" class="app-card" style="display:flex;flex-direction:column">
            @csrf
            @method('PUT')
            <div class="card-pad" style="flex:1">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">Status &amp; Tampilan</h2>
                        <p class="card-sub">Nyalakan saat pengumuman dibuka; matikan kapan saja untuk menyembunyikan dari publik.</p>
                    </div>
                    <span class="badge {{ $isScheduled ? 'badge--amber' : ($enabled ? 'badge--green' : 'badge--gray') }}">{{ $isScheduled ? 'HITUNG MUNDUR' : ($enabled ? 'ON' : 'OFF') }}</span>
                </div>

                <div class="field">
                    <label class="check">
                        <input type="hidden" name="show_kelulusan" value="0">
                        <input type="checkbox" name="show_kelulusan" value="1" @checked($enabled)>
                        <span>
                            <strong>Tampilkan Cek Kelulusan di Pengumuman</strong>
                            <span class="hint" style="display:block;margin-top:2px">Jika nonaktif, kotak cek kelulusan disembunyikan dari halaman Pengumuman.</span>
                        </span>
                    </label>
                </div>

                <div class="field">
                    <label class="check">
                        <input type="hidden" name="kelulusan_show_print" value="0">
                        <input type="checkbox" name="kelulusan_show_print" value="1" @checked($showPrint)>
                        <span>
                            <strong>Aktifkan tombol "Cetak Kartu"</strong>
                            <span class="hint" style="display:block;margin-top:2px">Jika nonaktif, tombol Cetak Kartu disembunyikan dari tampilan kartu hasil kelulusan siswa.</span>
                        </span>
                    </label>
                </div>

                <div class="grid2">
                    <div class="field">
                        <label for="kelulusan_title">Judul bagian <span style="color:#dc2626" aria-hidden="true">*</span></label>
                        <input id="kelulusan_title" type="text" name="kelulusan_title" value="{{ old('kelulusan_title', $title) }}" required maxlength="120">
                    </div>
                    <div class="field">
                        <label for="kelulusan_year">Tahun ajaran <span style="color:#dc2626" aria-hidden="true">*</span></label>
                        <input id="kelulusan_year" type="text" name="kelulusan_year" value="{{ old('kelulusan_year', $year) }}" required maxlength="40" placeholder="2025/2026">
                    </div>
                </div>

                <div class="field">
                    <label for="kelulusan_open_at">Jadwal buka otomatis (opsional, WIB)</label>
                    <input id="kelulusan_open_at" type="datetime-local" name="kelulusan_open_at" value="{{ old('kelulusan_open_at', $openAtInput) }}">
                    <div class="hint">Kosongkan agar langsung dibuka sekarang. Jika diisi (misal 20 Desember 00:00), halaman Pengumuman menampilkan <strong>kotak hitung mundur</strong> dan otomatis membuka cek kelulusan tepat saat waktunya tiba.</div>
                </div>

                <div class="field">
                    <label for="kelulusan_external_url">Link halaman cek kelulusan (opsional)</label>
                    <input id="kelulusan_external_url" type="url" name="kelulusan_external_url" value="{{ old('kelulusan_external_url', $externalUrl) }}" placeholder="https://kelulusan.sman1mojokerto.sch.id/...">
                    <div class="hint">Tempel link situs/portal cek kelulusan jika ingin siswa diarahkan ke halaman tersebut saat waktu hitung mundur selesai.</div>
                    @error('kelulusan_external_url')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div class="field" style="margin-bottom:0">
                    <label for="kelulusan_note">Keterangan singkat untuk siswa</label>
                    <textarea id="kelulusan_note" name="kelulusan_note" rows="2" maxlength="500" style="min-height:80px">{{ old('kelulusan_note', $note) }}</textarea>
                </div>
            </div>
            <div class="form-footer">
                <button type="submit" class="adm-btn adm-btn--normal">Simpan pengaturan</button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.kelulusan.import') }}" enctype="multipart/form-data" class="app-card" style="display:flex;flex-direction:column">
            @csrf
            <div class="card-pad" style="flex:1">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">Unggah Data Kelulusan Siswa <span class="badge badge--gray" style="margin-left:6px">Opsional</span></h2>
                        <p class="card-sub">Boleh dilewati jika memakai Link eksternal. Mendukung Excel (.xlsx, .xls), CSV, TXT, dan PDF berbasis teks (maks. 10 MB).</p>
                    </div>
                </div>

                <div class="field">
                    <label for="graduation_file">Pilih berkas data kelulusan (opsional)</label>
                    <input id="graduation_file" type="file" name="file" accept=".xlsx,.xls,.csv,.tsv,.txt,.pdf" required>
                    <div class="hint">Hanya perlu diunggah bila ingin form pencarian <strong>Nama &amp; NIS</strong> langsung di halaman Pengumuman. Kolom tambahan seperti <em>Kelas, Alamat, Nilai, Status</em> otomatis tampil di kartu siswa.</div>
                    @error('file')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div class="field">
                    <label for="kelulusan_open_at">Jadwal buka otomatis (opsional, WIB)</label>
                    <input id="kelulusan_open_at" type="datetime-local" name="kelulusan_open_at" value="{{ old('kelulusan_open_at', $openAtInput) }}">
                    <div class="hint">Kosongkan agar langsung dibuka sekarang. Jika diisi (misal 20 Desember 00:00), halaman Pengumuman menampilkan <strong>kotak hitung mundur</strong> dan otomatis membuka cek kelulusan tepat saat waktunya tiba.</div>
                </div>

                <div class="field">
                    <label for="kelulusan_external_url">Link halaman cek kelulusan (opsional)</label>
                    <input id="kelulusan_external_url" type="url" name="kelulusan_external_url" value="{{ old('kelulusan_external_url', $externalUrl) }}" placeholder="https://kelulusan.sman1mojokerto.sch.id/...">
                    <div class="hint">Tempel link situs/portal cek kelulusan jika ingin siswa diarahkan ke halaman tersebut saat waktu hitung mundur selesai.</div>
                    @error('kelulusan_external_url')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div class="field" style="margin-bottom:0">
                    <label class="check">
                        <input type="checkbox" name="replace" value="1" checked>
                        <span>
                            <strong>Ganti semua data lama</strong>
                            <span class="hint" style="display:block;margin-top:2px">Hilangkan centang bila ingin menambahkan ke data siswa yang sudah tersimpan.</span>
                        </span>
                    </label>
                </div>
            </div>
            <div class="form-footer">
                <button type="submit" class="adm-btn adm-btn--normal">Unggah &amp; Impor Data</button>
            </div>
        </form>
    </div>

    @include('admin.kelulusan.records-table')
</div>
@endsection
