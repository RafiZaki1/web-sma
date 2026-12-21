<!-- Featured News Highlight + Side News -->
<section id="berita">
    <div class="wrap">
        <div class="head" data-reveal>
            <div>
                <h2>Kabar dari Smansa</h2>
                <p class="lead">Kabar terbaru sekolah, prestasi siswa, dan liputan kegiatan SMAN 1 Kota Mojokerto.</p>
            </div>
            <a href="{{ route('berita.index') }}" class="more-link">Semua berita &rarr;</a>
        </div>

        @if($featuredNews)
        <div class="news">
            <a href="{{ route('berita.show', $featuredNews->slug) }}" class="card big" data-reveal>
                <div class="ph">
                    <img src="{{ $featuredNews->image_url }}" alt="{{ $featuredNews->title }}" loading="lazy" width="1200" height="750">
                </div>
                <div style="display:flex;gap:8px;align-items:center">
                    @unless($featuredNews->isLegacySiteSource())
                    <span class="src {{ $featuredNews->source !== 'instagram' ? 'manual' : '' }}">
                        @if($featuredNews->source === 'instagram')
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                        Dari Instagram
                        @elseif($featuredNews->source === 'media')
                        Liputan {{ $featuredNews->author }}
                        @else
                        Berita Sekolah
                        @endif
                    </span>
                    @endunless
                    <span class="level">{{ $featuredNews->category }}</span>
                </div>
                <h3>{{ $featuredNews->title }}</h3>
                <p style="color:var(--muted);font-size:15px">{{ $featuredNews->excerpt }}</p>
                <time class="date" datetime="{{ $featuredNews->published_at->format('Y-m-d') }}">
                    {{ $featuredNews->published_at->translatedFormat('d F Y') }}
                </time>
            </a>

            <div class="news-side">
                @foreach($sideNews as $item)
                <a href="{{ route('berita.show', $item->slug) }}" class="card" data-reveal style="--d: {{ ($loop->index + 1) * 100 }}ms">
                    <div class="ph">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" width="640" height="400">
                    </div>
                    <div style="display:grid;gap:8px">
                        @unless($item->isLegacySiteSource())
                        <span class="src {{ $item->source !== 'instagram' ? 'manual' : '' }}" style="justify-self:start">
                            @if($item->source === 'instagram')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                            Dari Instagram
                            @elseif($item->source === 'media')
                            Liputan {{ $item->author }}
                            @else
                            Berita Sekolah
                            @endif
                        </span>
                        @endunless
                        <h3>{{ $item->title }}</h3>
                        <time class="date" datetime="{{ $item->published_at->format('Y-m-d') }}">
                            {{ $item->published_at->translatedFormat('d F Y') }}
                        </time>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

<!-- Video Profil Sekolah (Dinamis dari Admin -> Beranda & Statistik) -->
@if(($stats['home_video_enabled'] ?? '1') !== '0')
@php
    $videoBadge = trim((string) ($stats['home_video_badge'] ?? '')) ?: 'Video Profil Sekolah';
    $videoTitle = trim((string) ($stats['home_video_title'] ?? '')) ?: 'Mengenal Lebih Dekat Profil SMAN 1 Kota Mojokerto';
    $videoDesc = trim((string) ($stats['home_video_description'] ?? '')) ?: 'Tonton video profil SMA Negeri 1 Kota Mojokerto untuk melihat secara langsung suasana belajar, fasilitas unggulan, prestasi siswa, serta budaya Sekolah Adiwiyata Nasional yang inspiratif.';
    $videoUrl = trim((string) ($stats['home_video_url'] ?? ''));
    $videoEmbed = \App\Support\Sekolah::youtubeEmbedUrl($videoUrl);
    $videoChannel = trim((string) ($stats['home_video_channel'] ?? '')) ?: 'Official YouTube SMAN 1 Kota Mojokerto';
    $videoCaption = trim((string) ($stats['home_video_caption'] ?? '')) ?: 'Tonton di YouTube · Resolusi HD';
    $channelUrl = trim((string) ($stats['youtube_url'] ?? ''));
    $videoChannelUrl = ($channelUrl !== '' && ! str_starts_with($channelUrl, '[[')) ? $channelUrl : ($videoUrl !== '' ? $videoUrl : route('profil'));
    $videoTargetUrl = $videoUrl !== '' ? $videoUrl : $videoChannelUrl;
    $videoChannelExternal = str_starts_with($videoChannelUrl, 'http://') || str_starts_with($videoChannelUrl, 'https://');
    $videoIsExternal = str_starts_with($videoTargetUrl, 'http://') || str_starts_with($videoTargetUrl, 'https://');
@endphp
<section class="video-profile" id="video-profil" aria-labelledby="video-profil-title">
    <div class="wrap">
        <div class="vp-grid">
            <div class="vp-copy" data-reveal>
                <span class="vp-badge">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 0 0 1.53.85l10.8-6.86a1 1 0 0 0 0-1.7L9.53 4.29A1 1 0 0 0 8 5.14Z"/></svg>
                    {{ $videoBadge }}
                </span>
                <h2 id="video-profil-title">{{ $videoTitle }}</h2>
                <p class="vp-desc">{{ $videoDesc }}</p>

                <a href="{{ $videoChannelUrl }}" class="vp-channel" @if($videoChannelExternal) target="_blank" rel="noopener" @endif>
                    <span class="vp-channel-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.14v13.72a1 1 0 0 0 1.53.85l10.8-6.86a1 1 0 0 0 0-1.7L9.53 4.29A1 1 0 0 0 8 5.14Z"/></svg>
                    </span>
                    <span class="vp-channel-meta">
                        <strong>{{ $videoChannel }}</strong>
                        <small>{{ $videoCaption }}</small>
                    </span>
                </a>
            </div>

            <div class="vp-media" data-reveal style="--d: 120ms">
                @if($videoEmbed)
                    <div class="vp-frame">
                        <iframe
                            src="{{ $videoEmbed }}"
                            title="{{ $videoTitle }}"
                            loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen
                        ></iframe>
                    </div>
                @else
                    <a href="{{ $videoTargetUrl }}" class="vp-placeholder" @if($videoIsExternal) target="_blank" rel="noopener" @endif aria-label="Buka {{ $videoTitle }}">
                        <img src="/images/hero/smansa-hero-1280.webp" alt="{{ $videoTitle }}" loading="lazy" width="1280" height="720">
                        <span class="vp-placeholder-overlay">
                            <span class="vp-play-btn" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.14v13.72a1 1 0 0 0 1.53.85l10.8-6.86a1 1 0 0 0 0-1.7L9.53 4.29A1 1 0 0 0 8 5.14Z"/></svg>
                            </span>
                            <span class="vp-placeholder-chip">
                                {{ $videoIsExternal ? 'Tonton di YouTube' : 'Lihat Profil Sekolah' }}
                            </span>
                        </span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
@endif
