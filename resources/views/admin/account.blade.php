@extends('admin.layout')

@section('title', 'Akun')

@section('content')
<div class="card" style="max-width:520px">
    <h1>Ganti kata sandi</h1>
    <p class="hint" style="margin-top:-8px;margin-bottom:20px">Masuk sebagai {{ auth()->user()->email }}. Setelah diganti, sesi di perangkat lain akan keluar.</p>
    <form method="POST" action="{{ route('admin.password.update') }}">
        @csrf @method('PUT')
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
        <button type="submit" class="btn">Simpan kata sandi</button>
    </form>
</div>
@endsection
