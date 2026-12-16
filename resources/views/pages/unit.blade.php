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
            @foreach($links as $item)
            @php
                [$name, $text, $url, $action] = $item;
                $badge = $item[4] ?? null;
                $isExternal = str_starts_with((string) $url, 'http://') || str_starts_with((string) $url, 'https://');
            @endphp
            <div class="surface-card service-card">
                @if($badge)<span class="pill-leaf">{{ $badge }}</span>@endif
                <h3>{{ $name }}</h3>
                <p>{{ $text }}</p>
                <a href="{{ $url }}" @if($isExternal) target="_blank" rel="noopener" @endif class="btn btn-outline btn-block">{{ $action }}</a>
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
