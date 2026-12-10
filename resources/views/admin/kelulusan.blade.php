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

    <!-- Tabel Data Tersimpan (Mengikuti pola standar .tablelist panel admin) -->
    <section class="app-card tablelist">
        <div class="tablelist__toolbar">
            <form method="GET" action="{{ route('admin.kelulusan.index') }}" class="tablelist__filters">
                <div class="search-wrap">
                    <x-admin.icon name="search" :size="18" />
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, NIS, atau status…" aria-label="Cari data kelulusan">
                </div>
                @if(!empty($statusOptions))
                    <select name="status" aria-label="Filter status kelulusan" onchange="this.form.submit()">
                        <option value="">Semua status</option>
                        @foreach($statusOptions as $stOpt)
                            <option value="{{ $stOpt }}" @selected($statusFilter === $stOpt)>{{ $stOpt }}</option>
                        @endforeach
                    </select>
                @endif
                @if(!empty($classOptions))
                    <select name="kelas" aria-label="Filter kelas" onchange="this.form.submit()">
                        <option value="">Semua kelas</option>
                        @foreach($classOptions as $clsOpt)
                            <option value="{{ $clsOpt }}" @selected($classFilter === $clsOpt)>Kelas {{ $clsOpt }}</option>
                        @endforeach
                    </select>
                @endif
                <button type="submit" class="adm-btn adm-btn--ghost">Cari</button>
                @if($q !== '' || $statusFilter !== '' || $classFilter !== '')
                    <a href="{{ route('admin.kelulusan.index') }}" class="adm-btn adm-btn--ghost">Reset</a>
                @endif
            </form>

            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                <span class="tablelist__count">
                    @if($records && $records->total() !== $totalCount)
                        {{ number_format($records->total()) }} dari {{ number_format($totalCount) }} siswa
                    @else
                        {{ number_format($totalCount) }} siswa
                    @endif
                </span>
                @if($totalCount > 0)
                    <form method="POST" action="{{ route('admin.kelulusan.clear') }}" onsubmit="return confirm('Kosongkan seluruh data kelulusan siswa? Tindakan ini tidak bisa dibatalkan.')" style="margin:0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="adm-btn adm-btn--danger" style="min-height:40px;padding:0 14px;font-size:13.5px">Kosongkan semua</button>
                    </form>
                @endif
            </div>
        </div>

        @if($columns)
            <div style="padding:10px 18px;border-bottom:1px solid var(--app-border);background:#FAFCFF;font-size:13px;color:var(--app-muted)">
                Kolom aktif dari file:
                @foreach($columns as $col)
                    <span class="badge badge--blue" style="margin-left:4px">{{ $col }}</span>
                @endforeach
            </div>
        @endif

        <div class="tablelist__scroll">
            <table>
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Status</th>
                        <th>Detail Data dari File</th>
                        <th><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                @if(! $tableReady)
                    <tr><td colspan="5" class="tablelist__empty">Database perlu diperbarui. Klik tombol <strong>Perbarui database</strong> di bagian atas.</td></tr>
                @elseif($records && $records->count() > 0)
                    @foreach($records as $rec)
                        @php
                            $upper = mb_strtoupper(trim($rec->status));
                            $badgeClass = (str_contains($upper, 'TIDAK') || str_contains($upper, 'BELUM') || str_contains($upper, 'GAGAL'))
                                ? 'badge--red'
                                : (str_contains($upper, 'LULUS') ? 'badge--green' : 'badge--blue');
                        @endphp
                        <tr>
                            <td class="num" style="font-weight:700;white-space:nowrap">{{ $rec->nis }}</td>
                            <td><span class="tablelist__title">{{ $rec->name }}</span></td>
                            <td><span class="badge {{ $badgeClass }}">{{ $rec->status }}</span></td>
                            <td>
                                <div class="tablelist__tags" style="margin-top:0">
                                    @foreach(($rec->attributes_json ?? []) as $k => $v)
                                        @if(! in_array(mb_strtolower($k), ['nis', 'nama', 'status'], true))
                                            <span class="badge badge--gray"><strong style="color:var(--app-text)">{{ $k }}:</strong> {{ \Illuminate\Support\Str::limit((string) $v, 48) }}</span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <form method="POST" action="{{ route('admin.kelulusan.destroy', $rec) }}" onsubmit="return confirm('Hapus data {{ $rec->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-icon-btn adm-icon-btn--danger" aria-label="Hapus {{ $rec->name }}" title="Hapus">
                                            <x-admin.icon name="trash" :size="18" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr><td colspan="5" class="tablelist__empty">Belum ada data kelulusan yang diunggah. Unggah file Excel (.xlsx), CSV, atau PDF di atas.</td></tr>
                @endif
                </tbody>
            </table>
        </div>

        @if($records && $records->hasPages())
            <div class="tablelist__foot">{{ $records->links('admin.partials.pagination') }}</div>
        @endif
    </section>
</div>
@endsection
