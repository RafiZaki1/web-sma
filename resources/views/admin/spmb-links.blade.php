@extends('admin.layout')

@section('title', 'Link SPMB Jatim')

@section('content')
<div class="stack">
    <div class="pagetitle">
        <div>
            <h1 class="pagetitle__title">Link SPMB Jatim</h1>
            <p class="pagetitle__subtitle">Atur tautan resmi pendaftaran, juknis, dan informasi dari spmbjatim.net yang tampil di halaman Info SPMB. Kosongkan kolom bila tidak ingin ditampilkan.</p>
        </div>
        <div class="pagetitle__action">
            <a href="{{ route('spmb') }}#tautan-resmi" target="_blank" rel="noopener" class="adm-btn adm-btn--ghost">
                <x-admin.icon name="external" :size="18" />Lihat di halaman SPMB
            </a>
        </div>
    </div>

    <div class="app-card form-card">
        <form method="POST" action="{{ route('admin.spmb-links.update') }}">
            @csrf
            @method('PUT')
            <div class="card-pad">
                @foreach($fields as $key => [$label, $default, $type])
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
            </div>
            <div class="form-footer">
                <button type="submit" class="adm-btn adm-btn--normal">Simpan link SPMB</button>
            </div>
        </form>
    </div>
</div>
@endsection
