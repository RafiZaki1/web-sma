@extends('admin.layout')

@section('title', 'Info & Link SPMB')

@section('content')
<div class="stack">
    <div class="pagetitle">
        <div>
            <h1 class="pagetitle__title">Info, Jadwal &amp; Link SPMB Jatim</h1>
            <p class="pagetitle__subtitle">Kelola tahun SPMB, daya tampung, timeline jadwal, alur pendaftaran, serta tautan resmi spmbjatim.net.</p>
        </div>
        <div class="pagetitle__action">
            <a href="{{ route('spmb') }}" target="_blank" rel="noopener" class="adm-btn adm-btn--ghost">
                <x-admin.icon name="external" :size="18" />Lihat halaman SPMB
            </a>
        </div>
    </div>

    <div class="app-card form-card">
        <form method="POST" action="{{ route('admin.spmb-links.update') }}">
            @csrf
            @method('PUT')
            <div class="card-pad grid2">
                <h2 class="form-section span-all">Identitas &amp; Daya Tampung SPMB</h2>

                <div class="field">
                    <label for="spmb_tahun">Tahun SPMB <span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <input id="spmb_tahun" type="text" name="spmb_tahun" value="{{ old('spmb_tahun', $spmb['tahun']) }}" required maxlength="20">
                </div>
                <div class="field">
                    <label for="spmb_tahun_ajaran">Tahun Ajaran <span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <input id="spmb_tahun_ajaran" type="text" name="spmb_tahun_ajaran" value="{{ old('spmb_tahun_ajaran', $spmb['tahun_ajaran']) }}" required maxlength="30">
                </div>
                <div class="field">
                    <label for="spmb_daya_tampung">Daya Tampung (siswa) <span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <input id="spmb_daya_tampung" type="text" name="spmb_daya_tampung" value="{{ old('spmb_daya_tampung', $spmb['daya_tampung']) }}" required maxlength="20">
                </div>
                <div class="field">
                    <label for="spmb_rombel">Jumlah Rombel <span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <input id="spmb_rombel" type="text" name="spmb_rombel" value="{{ old('spmb_rombel', $spmb['rombel']) }}" required maxlength="20">
                </div>
                <div class="field">
                    <label for="spmb_daya_tampung_tahun">Acuan Daya Tampung <span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <input id="spmb_daya_tampung_tahun" type="text" name="spmb_daya_tampung_tahun" value="{{ old('spmb_daya_tampung_tahun', $spmb['daya_tampung_tahun']) }}" required maxlength="40" placeholder="TA 2026/2027">
                </div>
                <div class="field">
                    <label for="spmb_status_jadwal">Label Status Jadwal <span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <input id="spmb_status_jadwal" type="text" name="spmb_status_jadwal" value="{{ old('spmb_status_jadwal', $spmb['status_jadwal']) }}" required maxlength="120">
                </div>
                <div class="field span-all">
                    <label for="spmb_catatan_kuota">Catatan Kuota</label>
                    <input id="spmb_catatan_kuota" type="text" name="spmb_catatan_kuota" value="{{ old('spmb_catatan_kuota', $spmb['catatan_kuota']) }}" maxlength="500">
                </div>

                <h2 class="form-section span-all">Tautan Resmi SPMB Jawa Timur</h2>

                @foreach($linkFields as $key => [$label, $default, $type])
                    <div class="field">
                        <label for="{{ $key }}">{{ preg_replace('/^SPMB:\s*/', '', $label) }}</label>
                        <input
                            type="url"
                            id="{{ $key }}"
                            name="{{ $key }}"
                            value="{{ old($key, $values[$key] ?? '') }}"
                            placeholder="https://spmbjatim.net/..."
                        >
                        @error($key)<div class="err">{{ $message }}</div>@enderror
                    </div>
                @endforeach

                <h2 class="form-section span-all">Timeline Jadwal &amp; Alur Pendaftaran</h2>

                <div class="field span-all">
                    <label for="spmb_jadwal_lines">Timeline Jadwal SPMB</label>
                    <textarea id="spmb_jadwal_lines" name="spmb_jadwal_lines" rows="5" style="min-height:130px">{{ old('spmb_jadwal_lines', $jadwalText) }}</textarea>
                    <div class="hint">Satu tahap per baris dengan format: <code>Tanggal | Nama Tahap</code> (contoh: <code>11–12 Juni 2026 | Jalur Domisili: pendaftaran</code>).</div>
                </div>

                <div class="field span-all" style="margin-bottom:0">
                    <label for="spmb_alur_lines">Alur Pendaftaran SPMB</label>
                    <textarea id="spmb_alur_lines" name="spmb_alur_lines" rows="6" style="min-height:160px">{{ old('spmb_alur_lines', $alurText) }}</textarea>
                    <div class="hint">Satu langkah per baris dengan format: <code>Judul Langkah | Penjelasan singkat</code>.</div>
                </div>
            </div>
            <div class="form-footer">
                <button type="submit" class="adm-btn adm-btn--normal">Simpan Info &amp; Link SPMB</button>
            </div>
        </form>
    </div>
</div>
@endsection
