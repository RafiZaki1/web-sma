@extends('layouts.app')

@section('title', $news->title . ' — SMAN 1 Kota Mojokerto')
@section('meta_description', $news->excerpt)
@section('og_type', 'article')
@section('og_image', $news->image_url)
@section('crumb', $news->title)

@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'NewsArticle',
    'headline' => \Illuminate\Support\Str::limit($news->title, 110, ''),
    'description' => $news->excerpt,
    'image' => [\App\Support\Seo::url($news->image_url)],
    'datePublished' => $news->published_at->toDateString(),
    'dateModified' => $news->updated_at?->toAtomString(),
    'mainEntityOfPage' => \App\Support\Seo::canonical(),
    'articleSection' => $news->category,
    'inLanguage' => 'id-ID',
    'author' => ['@type' => 'Organization', 'name' => $news->sourceName()],
    'publisher' => ['@id' => \App\Support\Seo::url().'#sekolah', '@type' => 'EducationalOrganization', 'name' => 'SMAN 1 Kota Mojokerto', 'logo' => ['@type' => 'ImageObject', 'url' => \App\Support\Seo::url('/images/logo-smansa.png')]],
    'isBasedOn' => $news->source_url,
])) !!}</script>
@endpush

@section('content')
<div class="page-hero">
    <div class="wrap">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo;
            <a href="{{ route('berita.index') }}">Berita</a> &rsaquo;
            <span>{{ $news->category }}</span>
        </div>
        <div style="display:flex;gap:10px;align-items:center;margin-bottom:14px">
            <span class="badge">{{ $news->category }}</span>
            <span class="badge">{{ match($news->source) { 'instagram' => 'Dari Instagram', 'media' => 'Liputan Media', default => 'Redaksi Humas' } }}</span>
        </div>
        <h1 style="max-width:24ch;font-size:clamp(28px,3.8vw,46px)">{{ $news->title }}</h1>
        <p style="font-size:14px;margin-top:14px;color:rgba(255,255,255,.78)">
            <time datetime="{{ $news->published_at->toDateString() }}">{{ $news->published_at->translatedFormat('l, d F Y') }}</time> &bull; {{ $news->category }} &bull; Dibaca {{ $news->views }} kali
        </p>
        <p class="news-source">
            Sumber: <b>{{ $news->sourceName() }}</b>
            @if($news->source_url)
                &middot; <a href="{{ $news->source_url }}" target="_blank" rel="noopener">Baca artikel asli<span class="sr-only"> (membuka tab baru)</span> &nearr;</a>
            @endif
        </p>
    </div>
</div>

<section>
    <div class="wrap two" style="align-items:start">
        <article style="background:var(--paper);border:1px solid var(--line);border-radius:24px;overflow:hidden">
            <figure style="margin:0">
                <div style="aspect-ratio:16/9;background:var(--sky);overflow:hidden">
                    <img src="{{ $news->image_url }}" alt="{{ $news->image_credit ? \Illuminate\Support\Str::before($news->image_credit, ' Foto:') : $news->title }}" style="width:100%;height:100%;object-fit:cover" width="1200" height="675" fetchpriority="high">
                </div>
                @if($news->image_credit)
                    <figcaption style="padding:10px 32px 0;font-size:13px;color:var(--muted)">{{ $news->image_credit }}</figcaption>
                @endif
            </figure>
            {{-- Berita impor hanya tampil ringkasan + link ke media asli; berita lokal tampil cuplikan + tombol Baca selengkapnya. --}}
            @php
                $plainBody = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $news->content), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
                $isLocalArticle = blank($news->source_url) && $plainBody !== '';
                $bodyPreview = $isLocalArticle ? \Illuminate\Support\Str::limit($plainBody, 260) : '';
                $bodyIsLong = $isLocalArticle && mb_strlen($plainBody) > 260;
            @endphp
            <div class="news-summary">
                <h2 class="news-summary-title">Ringkasan</h2>
                <p class="news-summary-lead">{{ $news->excerpt }}</p>

                @if($isLocalArticle && mb_strtolower($plainBody) !== mb_strtolower(trim((string) $news->excerpt)))
                    <p style="margin-top:14px;color:var(--text);font-size:15.5px;line-height:1.75">{{ $bodyPreview }}</p>
                @endif

                @if($news->source_url)
                <div class="news-source-cta">
                    <div>
                        <small>Artikel lengkap</small>
                        <b>{{ $news->sourceName() }}</b>
                    </div>
                    <a href="{{ $news->source_url }}" target="_blank" rel="noopener" class="btn btn-ink">Baca di sumber<span class="sr-only">: {{ $news->sourceName() }} (membuka tab baru)</span> <span aria-hidden="true">&nearr;</span></a>
                </div>
                @elseif($isLocalArticle)
                <div class="news-source-cta">
                    <div>
                        <small>{{ $bodyIsLong ? 'Artikel lengkap' : 'Baca berita' }}</small>
                        <b>{{ $news->sourceName() }}</b>
                    </div>
                    <a href="{{ route('berita.full', $news->slug) }}" class="btn btn-ink">Baca selengkapnya &rarr;</a>
                </div>
                @endif

                <div class="news-actions">
                    <a href="{{ route('berita.index') }}" class="btn btn-outline">&larr; Kembali ke semua berita</a>
                    <a href="https://wa.me/?text={{ rawurlencode($news->title.' - '.\App\Support\Seo::canonical()) }}" target="_blank" rel="noopener" class="btn btn-sun">Bagikan via WhatsApp<span class="sr-only"> (membuka WhatsApp)</span></a>
                </div>
            </div>
        </article>

        <aside style="display:grid;gap:24px">
            <div class="surface-card">
                <h3>Berita Lainnya</h3>
                <div style="display:grid;gap:18px;margin-top:16px">
                    @foreach($relatedNews as $rel)
                    <a href="{{ route('berita.show', $rel->slug) }}" style="display:grid;grid-template-columns:88px 1fr;gap:14px;align-items:center">
                        <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" loading="lazy" width="88" height="68" style="width:88px;height:68px;object-fit:cover;border-radius:10px">
                        <div>
                            <h4 style="font-size:15px;line-height:1.3">{{ $rel->title }}</h4>
                            <time class="date" datetime="{{ $rel->published_at->toDateString() }}">{{ $rel->published_at->translatedFormat('d F Y') }}</time>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="surface-card" style="background:var(--sun)">
                <h3 style="color:var(--sun-ink)">Info SPMB 2027</h3>
                <p style="font-size:14px;color:#3A3208;margin-top:6px">
                    Cek simulasi rekomendasi jalur pendaftaran dan syarat berkas SPMB SMAN 1 Kota Mojokerto.
                </p>
                <a href="{{ route('spmb') }}" class="btn btn-ink" style="margin-top:14px;width:100%">Buka simulasi SPMB</a>
            </div>
        </aside>
    </div>
</section>
@endsection
