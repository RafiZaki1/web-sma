@if($isPrototype)
<div class="proto-strip" role="note" aria-label="Status website">
    <div class="wrap">
        <span>Rancangan website untuk SMAN 1 Kota Mojokerto — bukan situs resmi</span>
        <a href="{{ route('proposal') }}">Tentang proposal</a>
    </div>
</div>
@endif

@php $tickerNews = rescue(fn () => \App\Models\News::published()->orderByDesc('published_at')->orderByDesc('id')->take(8)->get(['title', 'slug', 'category', 'published_at']), collect(), false); @endphp
@if($tickerNews->isNotEmpty())
<div class="ticker" role="region" aria-label="Berita terbaru" data-marquee>
    <a href="{{ route('berita.index') }}" class="ticker-label">
        <span class="ticker-dot" aria-hidden="true"></span>Berita terbaru
    </a>
    <div class="ticker-viewport">
        <div class="ticker-track" style="--ticker-duration: {{ max(30, $tickerNews->count() * 9) }}s">
            @foreach([false, true] as $isCopy)
                <ul class="ticker-list" @if($isCopy) aria-hidden="true" @endif>
                    @foreach($tickerNews as $item)
                        <li>
                            <a href="{{ route('berita.show', $item->slug) }}" @if($isCopy) tabindex="-1" @endif>
                                <span class="ticker-cat">{{ $item->category }}</span>
                                {{ $item->title }}
                                <time datetime="{{ $item->published_at->toDateString() }}">{{ $item->published_at->translatedFormat('d M Y') }}</time>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    </div>
</div>
@endif

@php $headerMenu = \App\Models\MenuItem::tree(); @endphp
<header>
    <div class="wrap nav">
        <a href="{{ route('home') }}" class="brand">
            <img src="/images/logo-smansa-sm.webp" alt="Logo SMAN 1 Kota Mojokerto" width="54" height="47">
            <div>
                <strong>{{ $site['header_title'] }}</strong>
                <span>{{ $site['header_subtitle'] }}</span>
            </div>
        </a>

        <nav class="menu" aria-label="Menu utama">
            @foreach($headerMenu as $menu)
                @php $subs = $menu->children->where('visibility', 'semua'); @endphp
                @continue($menu->visibility !== 'semua')
                @if($subs->isEmpty())
                    <a href="{{ $menu->href() }}" class="{{ $menu->is_active ? 'active' : '' }}" @if($menu->isCurrent()) aria-current="page" @endif>{{ $menu->label }}</a>
                @else
                    <div class="menu-item has-sub">
                        <a href="{{ $menu->href() }}" class="{{ $menu->is_active ? 'active' : '' }}" @if($menu->isCurrent()) aria-current="page" @endif>{{ $menu->label }}</a>
                        <button type="button" class="sub-toggle" aria-expanded="false" aria-controls="sub-{{ $menu->id }}">
                            <span class="sr-only">Buka submenu {{ $menu->label }}</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <ul class="submenu" id="sub-{{ $menu->id }}">
                            @foreach($subs as $sub)
                                <li><a href="{{ $sub->href() }}" @if($sub->isCurrent()) aria-current="page" @endif>{{ $sub->label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach
        </nav>

        <div class="nav-actions">
            <div id="vue-portal-search"></div>

            <button type="button" class="theme-toggle" id="themeToggle" aria-label="Mode gelap" aria-pressed="false" title="Ganti mode terang/gelap">
                <svg class="ic-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/></svg>
                <svg class="ic-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
            </button>

            <a href="{{ route('spmb') }}" class="btn btn-sun">Info SPMB</a>

            <button class="burger" id="burgerBtn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobileNav">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    @php $spmbYear = \App\Support\Sekolah::spmbConfig()['tahun'] ?? config('sekolah.spmb.tahun'); @endphp
    <nav class="mobile-nav" id="mobileNav" aria-label="Menu seluler">
        @foreach($headerMenu as $menu)
            @if($menu->children->isNotEmpty())
                <div class="mobile-group">
                    <button type="button" class="mobile-drop-toggle{{ $menu->is_active ? ' active' : '' }}" aria-expanded="false" aria-controls="mobile-sub-{{ $menu->id }}">
                        <span>{{ $menu->label }}</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="mobile-sub" id="mobile-sub-{{ $menu->id }}" hidden>
                        @foreach($menu->children as $sub)
                            <a href="{{ $sub->href() }}" @if($sub->isCurrent()) aria-current="page" @endif>{{ $sub->label }}</a>
                        @endforeach
                    </div>
                </div>
            @else
                <a href="{{ $menu->href() }}" class="mobile-link{{ $menu->is_active ? ' active' : '' }}" @if($menu->isCurrent()) aria-current="page" @endif>{{ $menu->label }}</a>
            @endif
        @endforeach
        <a href="{{ route('spmb') }}" class="btn btn-sun">Info SPMB {{ $spmbYear }}</a>
    </nav>
</header>
