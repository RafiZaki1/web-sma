@extends('admin.layout')

@section('title', 'Pengaturan Sekolah')

@section('content')
<div class="stack">
<div class="pagetitle">
    <div>
        <h1 class="pagetitle__title">Pengaturan sekolah</h1>
        <p class="pagetitle__subtitle">Data ini tampil di beranda, profil, kontak, dan footer. Kolom kosong memakai nilai bawaan.</p>
    </div>
</div>
<div class="app-card form-card">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="card-pad grid2">
            @foreach($fields as $key => [$label, $default, $type])
                <div class="field" @if(in_array($type, ['textarea', 'image'])) style="grid-column:1/-1" @endif>
                    <label for="{{ $key }}">{{ $label }}</label>
                    @if($type === 'textarea')
                        <textarea id="{{ $key }}" name="{{ $key }}" @if(strlen($values[$key]) > 200) style="min-height:200px" @endif>{{ old($key, $values[$key]) }}</textarea>
                    @elseif($type === 'image')
                        <div style="display:flex;gap:18px;align-items:flex-start;flex-wrap:wrap">
                            <img src="{{ $values[$key] }}" alt="" style="width:120px;height:150px;object-fit:cover;object-position:50% 15%;border-radius:12px;background:#EDF2FB;border:1px solid #DDE5F2">
                            <div style="flex:1;min-width:240px">
                                @if(\App\Support\Uploads::enabled())
                                    <input type="file" id="{{ $key }}" name="{{ $key }}_file" accept="image/*">
                                    <div class="hint">Upload foto baru (JPG/PNG/WebP, maks. 8 MB), atau ganti alamatnya di bawah.</div>
                                @else
                                    <div class="hint">Upload belum aktif. Bila ada tombol "Perbarui database" di atas, klik dulu. Tempel URL gambar di kolom sebelah.</div>
                                @endif
                                <input type="text" name="{{ $key }}" value="{{ old($key, $values[$key]) }}" aria-label="Alamat {{ $label }}" style="margin-top:8px">
                            </div>
                        </div>
                        @error($key.'_file')<div class="err">{{ $message }}</div>@enderror
                    @else
                        <input type="{{ $type }}" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key]) }}">
                    @endif
                    @error($key)<div class="err">{{ $message }}</div>@enderror
                </div>
            @endforeach
        </div>
        <div class="form-footer">
            <button type="submit" class="adm-btn adm-btn--normal">Simpan pengaturan</button>
        </div>
    </form>
</div>
</div>
@endsection
