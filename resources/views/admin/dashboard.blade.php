@extends('admin.layout')

@section('title', 'Dashboard')

@php
    $fmt = fn ($n) => number_format((int) $n, 0, ',', '.');
    $hour = (int) now()->format('G');
    $greet = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));

    // Geometri grafik kombinasi: batang = berita terbit, garis = pembaca
    $W = 720; $H = 240; $padL = 34; $padR = 44; $padT = 14; $padB = 30;
    $plotW = $W - $padL - $padR; $plotH = $H - $padT - $padB;
    $niceMax = function (int $v) { if ($v <= 4) return 4; $p = 10 ** floor(log10($v)); foreach ([1, 2, 2.5, 5, 10] as $m) { if ($m * $p >= $v) return (int) ceil($m * $p); } return $v; };
    $maxCount = $niceMax((int) $monthly->max('count'));
    $maxViews = $niceMax((int) $monthly->max('views'));
    $slot = $plotW / max(1, $monthly->count());
    $barW = min(30, $slot * 0.5);
    $pts = $monthly->values()->map(function ($m, $i) use ($padL, $padT, $plotH, $slot, $maxCount, $maxViews) {
        $cx = $padL + $slot * $i + $slot / 2;
        return $m + [
            'cx' => round($cx, 1),
            'barH' => round($plotH * $m['count'] / $maxCount, 1),
            'ly' => round($padT + $plotH - $plotH * $m['views'] / $maxViews, 1),
        ];
    });
    $line = $pts->map(fn ($p) => $p['cx'].','.$p['ly'])->implode(' ');
    $area = 'M'.$pts->first()['cx'].','.($padT + $plotH).' L'.$pts->map(fn ($p) => $p['cx'].','.$p['ly'])->implode(' L').' L'.$pts->last()['cx'].','.($padT + $plotH).' Z';
    $yearCount = $monthly->sum('count'); $yearViews = $monthly->sum('views');
    $best = $monthly->sortByDesc('count')->first();

    // Donut inbox SPMB
    $inboxTotal = $inbox->sum();
    $inboxColors = ['Baru' => '#E3262B', 'Diproses' => '#1D4691', 'Selesai' => '#2F7A4D'];
    $r = 52; $circ = 2 * M_PI * $r; $offset = 0;

    $levelMax = max(1, $levels->max()); $catMax = max(1, $categories->max() ?? 1);
@endphp

@section('content')
<div class="stack">
    <section class="hero">
        <div style="position:relative;z-index:1;min-width:0">
            <p class="hero__eyebrow">Dashboard Pengelola · {{ now()->translatedFormat('l, d F Y') }}</p>
            <h1 class="hero__title">{{ $greet }}, {{ \Illuminate\Support\Str::of(auth()->user()->name)->before(' ') }} <span aria-hidden="true">👋</span></h1>
            <p class="hero__sub">Ringkasan konten website SMAN 1 Kota Mojokerto: berita, prestasi, agenda, dan pertanyaan calon siswa.</p>
        </div>
        <div class="hero__actions">
            <a href="{{ route('admin.news.create') }}" class="adm-btn adm-btn--sun"><x-admin.icon name="plus" :size="18" />Tulis berita</a>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="adm-btn adm-btn--glass"><x-admin.icon name="eye" :size="18" />Lihat website</a>
        </div>
    </section>

    <ul class="kpis" aria-label="Ringkasan angka">
        @foreach($kpis as $k)
            <li>
                <a href="{{ $k['href'] }}" class="app-card kpi">
                    <span class="kpi__icon tone-{{ $k['tone'] }}"><x-admin.icon :name="$k['icon']" /></span>
                    <span class="kpi__value num">{{ $fmt($k['value']) }}</span>
                    <span class="kpi__label">{{ $k['label'] }}</span>
                    @if(!is_null($k['delta']))
                        <span @class(['kpi__delta', 'kpi__delta--up' => $k['delta'] > 0, 'kpi__delta--flat' => !$k['delta']])>
                            @if($k['delta'] > 0)<x-admin.icon name="trending" :size="14" />+@endif{{ $fmt($k['delta']) }} {{ $k['deltaText'] }}
                        </span>
                    @else
                        <span class="kpi__delta kpi__delta--flat">{{ $k['deltaText'] }}</span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>

    <div class="dash-grid dash-grid--main">
        <section class="app-card card-pad">
            <div class="card-head">
                <div>
                    <h2 class="card-title">Statistik berita 12 bulan terakhir</h2>
                    <p class="card-sub">Jumlah berita terbit per bulan dan total pembacanya</p>
                </div>
                <div class="legend" aria-hidden="true">
                    <span><i style="background:#1D4691"></i>Berita terbit</span>
                    <span><i style="background:#F3BA10"></i>Pembaca</span>
                </div>
            </div>

            <div class="chart" data-chart>
                <svg viewBox="0 0 {{ $W }} {{ $H }}" role="img" aria-label="Grafik berita terbit dan pembaca per bulan">
                    <defs>
                        <linearGradient id="viewsFill" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0" stop-color="#F3BA10" stop-opacity=".28"/>
                            <stop offset="1" stop-color="#F3BA10" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    @foreach(range(0, 4) as $g)
                        @php($gy = round($padT + $plotH - $plotH * $g / 4, 1))
                        <line class="gridline" x1="{{ $padL }}" x2="{{ $W - $padR }}" y1="{{ $gy }}" y2="{{ $gy }}"/>
                        <text class="axis" x="{{ $padL - 8 }}" y="{{ $gy + 4 }}" text-anchor="end">{{ $fmt($maxCount * $g / 4) }}</text>
                        <text class="axis" x="{{ $W - $padR + 8 }}" y="{{ $gy + 4 }}">{{ $maxViews * $g / 4 >= 1000 ? round($maxViews * $g / 4 / 1000, 1).'rb' : $fmt($maxViews * $g / 4) }}</text>
                    @endforeach
                    <path class="area" d="{{ $area }}"/>
                    @foreach($pts as $p)
                        <g class="hit" tabindex="0" data-label="{{ $p['full'] }}" data-count="{{ $p['count'] }}" data-views="{{ $fmt($p['views']) }}" data-x="{{ $p['cx'] }}">
                            <rect class="zone" x="{{ round($p['cx'] - $slot / 2, 1) }}" y="{{ $padT }}" width="{{ round($slot, 1) }}" height="{{ $plotH }}" rx="6"/>
                            <rect @class(['bar', 'is-current' => $p['current']]) x="{{ round($p['cx'] - $barW / 2, 1) }}" y="{{ $padT + $plotH - $p['barH'] }}" width="{{ round($barW, 1) }}" height="{{ max(0, $p['barH']) }}" rx="5"/>
                            <text class="axis" x="{{ $p['cx'] }}" y="{{ $H - 8 }}" text-anchor="middle">{{ $p['label'] }}</text>
                            <title>{{ $p['full'] }}: {{ $p['count'] }} berita, {{ $fmt($p['views']) }} pembaca</title>
                        </g>
                    @endforeach
                    <polyline class="line" points="{{ $line }}"/>
                    @foreach($pts as $p)<circle class="dot" cx="{{ $p['cx'] }}" cy="{{ $p['ly'] }}" r="3.5"/>@endforeach
                </svg>
                <div class="chart-tip" role="status" aria-live="polite"></div>
            </div>

            <div class="chart-summary">
                <div><b class="num">{{ $fmt($yearCount) }}</b><span>Berita dalam 12 bulan</span></div>
                <div><b class="num">{{ $fmt($yearViews) }}</b><span>Kali dibaca</span></div>
                <div><b>{{ $best && $best['count'] ? $best['full'] : '—' }}</b><span>Bulan paling produktif</span></div>
            </div>
        </section>

        <div class="dash-grid">
            <section class="app-card card-pad">
                <h2 class="card-title" style="margin-bottom:14px">Perlu tindakan</h2>
                @if($todos)
                    <div class="todo">
                        @foreach($todos as $t)
                            <a href="{{ $t['href'] }}" @class(['is-red' => !empty($t['red'])])><x-admin.icon name="alert" :size="18" /><span>{{ $t['text'] }}</span></a>
                        @endforeach
                    </div>
                @else
                    <p class="todo-ok"><x-admin.icon name="check" :size="18" />Semua beres, tidak ada yang perlu ditindaklanjuti.</p>
                @endif
            </section>

            <section class="app-card card-pad">
                <h2 class="card-title" style="margin-bottom:14px">Akses cepat</h2>
                <div class="quick">
                    <a href="{{ route('admin.news.create') }}"><x-admin.icon name="news" />Tambah berita</a>
                    <a href="{{ route('admin.resource.create', 'prestasi') }}"><x-admin.icon name="trophy" />Tambah prestasi</a>
                    <a href="{{ route('admin.resource.create', 'agenda') }}"><x-admin.icon name="calendar" />Tambah agenda</a>
                    <a href="{{ route('admin.resource.create', 'galeri') }}"><x-admin.icon name="image" />Unggah foto</a>
                </div>
            </section>
        </div>
    </div>

    <div class="dash-grid dash-grid--3">
        <section class="app-card card-pad">
            <div class="card-head">
                <div><h2 class="card-title">Inbox SPMB</h2><p class="card-sub">Status pertanyaan calon siswa</p></div>
                <a href="{{ route('admin.resource.index', 'inbox-spmb') }}" class="adm-icon-btn" aria-label="Buka inbox SPMB"><x-admin.icon name="external" :size="16" /></a>
            </div>
            <div class="donut">
                <svg viewBox="0 0 140 140" role="img" aria-label="Diagram status inbox SPMB">
                    <circle cx="70" cy="70" r="{{ $r }}" fill="none" stroke="#EDF2FB" stroke-width="16"/>
                    @if($inboxTotal)
                        @foreach($inbox as $status => $n)
                            @if($n)
                                @php($len = $circ * $n / $inboxTotal)
                                <circle cx="70" cy="70" r="{{ $r }}" fill="none" stroke="{{ $inboxColors[$status] }}" stroke-width="16"
                                        stroke-dasharray="{{ round($len, 2) }} {{ round($circ - $len, 2) }}" stroke-dashoffset="{{ round(-$offset, 2) }}"
                                        transform="rotate(-90 70 70)"><title>{{ $status }}: {{ $n }}</title></circle>
                                @php($offset += $len)
                            @endif
                        @endforeach
                    @endif
                    <text class="donut__total" x="70" y="72" text-anchor="middle">{{ $fmt($inboxTotal) }}</text>
                    <text class="donut__cap" x="70" y="90" text-anchor="middle">pertanyaan</text>
                </svg>
                <ul>
                    @foreach($inbox as $status => $n)
                        <li><i style="background:{{ $inboxColors[$status] }}"></i>{{ $status }}<b class="num">{{ $fmt($n) }}<span class="muted" style="font-weight:600"> · {{ $inboxTotal ? round($n / $inboxTotal * 100) : 0 }}%</span></b></li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="app-card card-pad">
            <div class="card-head">
                <div><h2 class="card-title">Prestasi per tingkat</h2><p class="card-sub">Total {{ $fmt($levels->sum()) }} prestasi tercatat</p></div>
            </div>
            <ul class="hbars">
                @foreach($levels as $level => $n)
                    <li>
                        <div class="hbars__row"><span>{{ $level }}</span><b class="num">{{ $fmt($n) }}</b></div>
                        <div class="hbars__track"><div class="hbars__fill" style="width:{{ round($n / $levelMax * 100) }}%"></div></div>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="app-card card-pad">
            <div class="card-head">
                <div><h2 class="card-title">Berita per kategori</h2><p class="card-sub">Berita yang sedang tayang</p></div>
            </div>
            @if($categories->isEmpty())
                <p class="muted">Belum ada berita tayang.</p>
            @else
                <ul class="hbars hbars--sun">
                    @foreach($categories as $cat => $n)
                        <li>
                            <div class="hbars__row"><span>{{ $cat }}</span><b class="num">{{ $fmt($n) }}</b></div>
                            <div class="hbars__track"><div class="hbars__fill" style="width:{{ round($n / $catMax * 100) }}%"></div></div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <div class="dash-grid dash-grid--3">
        <section class="app-card card-pad">
            <div class="card-head"><div><h2 class="card-title">Berita terpopuler</h2><p class="card-sub">Paling banyak dibaca</p></div></div>
            @if($popular->isEmpty())
                <p class="muted">Belum ada berita.</p>
            @else
                <ol class="rank">
                    @foreach($popular as $i => $n)
                        <li>
                            <span class="rank__n">{{ $i + 1 }}</span>
                            <span class="rank__t">
                                <a href="{{ route('berita.show', $n->slug) }}" target="_blank" rel="noopener" title="{{ $n->title }}">{{ $n->title }}</a>
                                <small>{{ $n->category }} · {{ $n->published_at->translatedFormat('d M Y') }}</small>
                            </span>
                            <span class="rank__v num">{{ $fmt($n->views) }}</span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>

        <section class="app-card card-pad">
            <div class="card-head">
                <div><h2 class="card-title">Agenda mendatang</h2><p class="card-sub">Kegiatan terdekat di kalender</p></div>
                <a href="{{ route('admin.resource.index', 'agenda') }}" class="adm-icon-btn" aria-label="Buka agenda"><x-admin.icon name="external" :size="16" /></a>
            </div>
            @if($agendas->isEmpty())
                <p class="muted">Belum ada agenda mendatang. <a href="{{ route('admin.resource.create', 'agenda') }}">Tambah agenda</a>.</p>
            @else
                <ul class="feed">
                    @foreach($agendas as $a)
                        <li>
                            <span class="agenda-date"><b>{{ $a->event_date->format('d') }}</b><small>{{ $a->event_date->translatedFormat('M Y') }}</small></span>
                            <span class="feed__t">
                                <a href="{{ route('admin.resource.edit', ['agenda', $a->id]) }}">{{ $a->title }}</a>
                                <small>{{ $a->time_range }} · {{ $a->location }}</small>
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="app-card card-pad">
            <div class="card-head"><div><h2 class="card-title">Aktivitas terbaru</h2><p class="card-sub">Perubahan konten terakhir</p></div></div>
            @if($activities->isEmpty())
                <p class="muted">Belum ada aktivitas.</p>
            @else
                <ul class="feed">
                    @foreach($activities as $act)
                        <li>
                            <span class="feed__icon {{ $act['tone'] }}"><x-admin.icon :name="$act['icon']" :size="18" /></span>
                            <span class="feed__t">
                                <a href="{{ $act['href'] }}" title="{{ $act['verb'] }}: {{ $act['title'] }}">{{ $act['verb'] }}: {{ $act['title'] }}</a>
                                <small>{{ $act['at']->diffForHumans() }} · {{ $act['module'] }}</small>
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const chart = document.querySelector('[data-chart]');
    if (!chart) return;
    const svg = chart.querySelector('svg');
    const tip = chart.querySelector('.chart-tip');
    const show = (g) => {
        const scale = svg.getBoundingClientRect().width / svg.viewBox.baseVal.width;
        tip.innerHTML = `<strong>${g.dataset.label}</strong><i style="background:#1D4691"></i>${g.dataset.count} berita terbit<br><i style="background:#F3BA10"></i>${g.dataset.views} kali dibaca`;
        tip.style.left = `${g.dataset.x * scale}px`;
        tip.style.top = `${28 * scale}px`;
        tip.classList.add('is-on');
    };
    chart.querySelectorAll('.hit').forEach((g) => {
        g.querySelector('title')?.remove();
        g.addEventListener('mouseenter', () => show(g));
        g.addEventListener('focus', () => show(g));
        g.addEventListener('mouseleave', () => tip.classList.remove('is-on'));
        g.addEventListener('blur', () => tip.classList.remove('is-on'));
    });
})();
</script>
@endpush
