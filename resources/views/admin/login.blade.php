@extends('admin.layout')

@section('title', 'Masuk')

@section('content')
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-stripe" aria-hidden="true"></div>
        <div class="auth-card__brand">
            <img src="/images/logo-smansa.png" alt="" width="52" height="52">
            <span><strong>SMAN 1 Kota Mojokerto</strong><small>Panel Admin Website</small></span>
        </div>
        <h1>Masuk ke panel admin</h1>
        <p class="hint" style="margin:0 0 22px">Kelola berita, prestasi, agenda, dan inbox SPMB.</p>

        @if(config('app.read_only'))
            <div class="flash flash--warn">
                <span>Ini web versi online (baca saja). Kelola konten lewat panel admin di komputer lokal,
                lalu jalankan <code>php artisan portal:snapshot</code> dan push ke GitHub untuk memperbarui web ini.</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                @error('email')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>
            <div class="field">
                <label class="check" style="border:0;padding:0"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
            </div>
            <button type="submit" class="adm-btn adm-btn--normal">Masuk</button>
        </form>
    </div>
</div>
@endsection
