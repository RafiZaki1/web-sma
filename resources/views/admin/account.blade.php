@extends('admin.layout')

@section('title', 'Akun')

@section('content')
<div class="stack">
<div class="pagetitle">
    <div>
        <h1 class="pagetitle__title">Akun &amp; kata sandi</h1>
        <p class="pagetitle__subtitle">Masuk sebagai {{ auth()->user()->email }}. Setelah diganti, sesi di perangkat lain akan keluar.</p>
    </div>
</div>
<div class="app-card form-card" style="max-width:560px">
    <form method="POST" action="{{ route('admin.password.update') }}">
        @csrf @method('PUT')
        <div class="card-pad">
        <div class="field">
            <label for="current_password">Kata sandi saat ini</label>
            <input type="password" id="current_password" name="current_password" required autocomplete="current-password">
            @error('current_password')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="password">Kata sandi baru</label>
            <input type="password" id="password" name="password" required autocomplete="new-password" minlength="10">
            <div class="hint">Minimal 10 karakter, berisi huruf dan angka.</div>
            @error('password')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="password_confirmation">Ulangi kata sandi baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
        </div>
        </div>
        <div class="form-footer">
            <button type="submit" class="adm-btn adm-btn--normal">Simpan kata sandi</button>
        </div>
    </form>
</div>
</div>
@endsection
