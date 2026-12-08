@extends('layouts.app')

@section('title', $title.' — SMAN 1 Kota Mojokerto')
@section('meta_description', $intro.' SMAN 1 Kota Mojokerto.')

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">{{ $title }}</span>
        </nav>
        <h1>{{ $title }}</h1>
        <p>{{ $intro }}</p>
    </div>
</div>

<section>
    <div class="wrap">
        <div class="service-grid">
            @foreach($links as [$name, $text, $url, $action])
            <div class="surface-card service-card">
                <h3>{{ $name }}</h3>
                <p>{{ $text }}</p>
                <a href="{{ $url }}" class="btn btn-outline btn-block">{{ $action }}</a>
            </div>
            @endforeach
        </div>
        @if($news->isEmpty() && $agendas->isEmpty() && $documents->isEmpty())
            <p class="empty-note" style="margin-top:24px">Belum ada berita, agenda, atau dokumen {{ $title }}.</p>
        @endif
    </div>
</section>

@include('partials.unit-content', ['unitName' => $title, 'tint' => true])
@endsection
