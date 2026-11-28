@extends('admin.layout')

@section('title', 'Masuk')

@section('content')
<div class="card" style="max-width:400px;margin:60px auto">
    <h1>Masuk Panel Admin</h1>
    @if(config('app.read_only'))
        <div class="flash" style="background:#fff4d1;border-color:#f5c518;color:#5c4400">
            Ini web versi online (baca saja). Kelola konten lewat panel admin di komputer lokal,
            lalu jalankan <code>php artisan portal:snapshot</code> dan push ke GitHub untuk memperbarui web ini.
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
            <label style="font-weight:400"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        </div>
        <button type="submit" class="btn" style="width:100%">Masuk</button>
    </form>
</div>
@endsection
