@extends('layouts.app')

@section('title', $news->title . ' — Artikel Lengkap | SMAN 1 Kota Mojokerto')
@section('meta_description', $news->excerpt)
@section('og_type', 'article')
@section('og_image', $news->image_url)
@section('crumb', $news->title)

@section('content')
<div class="page-hero">
    <div class="wrap">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo;
            <a href="{{ route('berita.index') }}">Berita</a> &rsaquo;
            <a href="{{ route('berita.show', $news->slug) }}">Ringkasan</a> &rsaquo;
            <span aria-current="page">Artikel Lengkap</span>
        </div>
        <div style="display:flex;gap:10px;align-items:center;margin-bottom:14px">
            <span class="badge">{{ $news->category }}</span>
            <span class="badge">{{ match($news->source) { 'instagram' => 'Dari Instagram', 'media' => 'Liputan Media', default => 'Redaksi Humas' } }}</span>
        </div>
        <h1 style="max-width:24ch;font-size:clamp(28px,3.8vw,46px)">{{ $news->title }}</h1>
        <p style="font-size:14px;margin-top:14px;color:rgba(255,255,255,.78)">
            <time datetime="{{ $news->published_at->toDateString() }}">{{ $news->published_at->translatedFormat('l, d F Y') }}</time> &bull; {{ $news->category }} &bull; Penulis: {{ $news->author }}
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

            <div class="news-summary">
                @if($news->excerpt)
                    <p class="news-summary-lead" style="padding-bottom:16px;border-bottom:1px solid var(--line)">{{ $news->excerpt }}</p>
                @endif

                <div class="news-full-body" style="margin-top:18px;font-size:16px;line-height:1.82;color:var(--text);display:grid;gap:14px">
                    {!! \App\Support\HtmlSanitizer::clean((string) $news->content) !!}
                </div>

                @if($news->source_url)
                    <div class="news-source-cta" style="margin-top:24px">
                        <div>
                            <small>Sumber asli</small>
                            <b>{{ $news->sourceName() }}</b>
                        </div>
                        <a href="{{ $news->source_url }}" target="_blank" rel="noopener" class="btn btn-ink">Buka sumber &nearr;</a>
                    </div>
                @endif

                <div class="news-actions">
                    <a href="{{ route('berita.show', $news->slug) }}" class="btn btn-outline">&larr; Kembali ke ringkasan</a>
                    <a href="{{ route('berita.index') }}" class="btn btn-outline">Semua berita</a>
                    <a href="https://wa.me/?text={{ rawurlencode($news->title.' - '.route('berita.full', $news->slug)) }}" target="_blank" rel="noopener" class="btn btn-sun">Bagikan via WhatsApp</a>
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
