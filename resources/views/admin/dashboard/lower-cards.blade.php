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
                                @php $len = $circ * $n / $inboxTotal; @endphp
                                <circle cx="70" cy="70" r="{{ $r }}" fill="none" stroke="{{ $inboxColors[$status] }}" stroke-width="16"
                                        stroke-dasharray="{{ round($len, 2) }} {{ round($circ - $len, 2) }}" stroke-dashoffset="{{ round(-$offset, 2) }}"
                                        transform="rotate(-90 70 70)"><title>{{ $status }}: {{ $n }}</title></circle>
                                @php $offset += $len; @endphp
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

@push('scripts')
<script>
(() => {
    const dateEl = document.querySelector('[data-wib-date]');
    const greetEl = document.querySelector('[data-wib-greet]');
    const syncWibClock = () => {
        try {
            const now = new Date();
            const dStr = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta', weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
            }).format(now);
            const tStr = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', hour12: false,
            }).format(now).replace('.', ':');
            const hour = parseInt(new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Jakarta', hour: '2-digit', hour12: false,
            }).format(now), 10);
            const greet = hour < 11 ? 'Selamat pagi' : (hour < 15 ? 'Selamat siang' : (hour < 18 ? 'Selamat sore' : 'Selamat malam'));
            if (dateEl) dateEl.textContent = `Dashboard Pengelola · ${dStr} · ${tStr} WIB`;
            if (greetEl) greetEl.textContent = greet;
        } catch {}
    };
    syncWibClock();
    setInterval(syncWibClock, 30000);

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
