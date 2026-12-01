{{-- Ikon media sosial; hanya yang URL-nya terisi (config/sekolah.php atau Admin → Pengaturan). --}}
@php
    $socialIcons = [
        'instagram' => ['Instagram', '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/>'],
        'tiktok' => ['TikTok', '<path d="M14 4v10.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 4c.5 2.5 2.5 4 5 4"/>'],
        'youtube' => ['YouTube', '<rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="m10 9 5 3-5 3V9Z"/>'],
        'facebook' => ['Facebook', '<path d="M15 3h-2.5A3.5 3.5 0 0 0 9 6.5V9H6.5v3.5H9V21h3.5v-8.5H15l.5-3.5h-3V7a1 1 0 0 1 1-1H15V3Z"/>'],
    ];
    $socialLinks = \App\Support\Sekolah::sosial();
    $socialSample = \App\Support\Sekolah::sosialIsSample();
@endphp
@if($socialLinks)
<div class="social {{ $class ?? '' }}">
    @foreach($socialLinks as $network => $url)
    <a href="{{ $url }}" target="_blank" rel="noopener{{ $socialSample ? '' : ' me' }}" aria-label="{{ $socialIcons[$network][0] }} SMAN 1 Kota Mojokerto{{ $socialSample ? ', tautan contoh' : '' }} (membuka tab baru)" @if($socialSample) title="Tautan contoh, akan diganti akun resmi sekolah" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $socialIcons[$network][1] !!}</svg>
    </a>
    @endforeach
    @if($socialSample)<small class="social-sample" aria-hidden="true">Tautan contoh</small>@endif
</div>
@endif
