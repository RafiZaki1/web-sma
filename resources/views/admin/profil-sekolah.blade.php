@extends('admin.layout')

@section('title', 'Visi, Misi & Profil')

@section('content')
<div class="stack">
    <div class="pagetitle">
        <div>
            <h1 class="pagetitle__title">Visi, Misi &amp; Profil Sekolah</h1>
            <p class="pagetitle__subtitle">Atur Visi, Misi, status sambutan resmi Kepala Sekolah, serta sorotan layanan alumni.</p>
        </div>
        <div class="pagetitle__action">
            <a href="{{ route('profil') }}#visi-misi" target="_blank" rel="noopener" class="adm-btn adm-btn--ghost">
                <x-admin.icon name="external" :size="18" />Lihat halaman Profil
            </a>
        </div>
    </div>

    <div class="app-card form-card">
        <form method="POST" action="{{ route('admin.profile-content.update') }}">
            @csrf
            @method('PUT')
            <div class="card-pad">
                <h2 class="form-section">Visi &amp; Misi Sekolah</h2>

                <div class="field">
                    <label for="profil_visi">Visi Sekolah <span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <textarea id="profil_visi" name="profil_visi" rows="3" required maxlength="1000">{{ old('profil_visi', $visi) }}</textarea>
                    @error('profil_visi')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div class="field">
                    <label for="profil_misi">Misi Sekolah <span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <textarea id="profil_misi" name="profil_misi" rows="9" required maxlength="5000" style="min-height:220px">{{ old('profil_misi', $misi) }}</textarea>
                    <div class="hint">Tulis satu butir misi per baris.</div>
                    @error('profil_misi')<div class="err">{{ $message }}</div>@enderror
                </div>

                <h2 class="form-section">Sambutan Kepala Sekolah &amp; Alumni</h2>

                <div class="field">
                    <label class="check">
                        <input type="hidden" name="principal_verified" value="0">
                        <input type="checkbox" name="principal_verified" value="1" @checked(old('principal_verified', $principalVerified ? '1' : '0') === '1')>
                        <span>
                            <strong>Tampilkan Sambutan Kepala Sekolah Resmi (bukan draf)</strong>
                            <span class="hint" style="display:block;margin-top:2px">Centang setelah nama, foto, kutipan, dan naskah sambutan Kepala Sekolah selesai diisi di menu <a href="{{ route('admin.settings.edit') }}">Pengaturan Sekolah</a>.</span>
                        </span>
                    </label>
                </div>

                <div class="field" style="margin-bottom:0">
                    <label for="alumni_highlight">Sorotan informasi di halaman Layanan Alumni</label>
                    <textarea id="alumni_highlight" name="alumni_highlight" rows="2" maxlength="500" style="min-height:80px">{{ old('alumni_highlight', $alumniHighlight) }}</textarea>
                    @error('alumni_highlight')<div class="err">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="form-footer">
                <button type="submit" class="adm-btn adm-btn--normal">Simpan Visi &amp; Misi</button>
            </div>
        </form>
    </div>
</div>
@endsection
