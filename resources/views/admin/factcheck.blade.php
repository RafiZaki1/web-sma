@extends('admin.layout')

@section('title', 'Cek Fakta')

@section('content')
    @vite(['resources/css/cek-fakta.css', 'resources/js/cek-fakta-admin.js'])
    <div id="vue-cek-fakta-admin" data-csrf="{{ csrf_token() }}" data-categories="{{ json_encode(\App\Models\FactCheck::CATEGORIES) }}">
        <p class="muted">Memuat panel moderasi...</p>
    </div>
@endsection
