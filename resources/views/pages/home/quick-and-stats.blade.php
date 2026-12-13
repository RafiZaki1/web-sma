<!-- Quick Access Bar -->
@php
    $services = \App\Models\Setting::services();
    $showKalender = \App\Models\Setting::get('show_kalender') !== '0';
    $showUnduhan = \App\Models\Setting::get('show_unduhan') !== '0';
    $quickCount = count(array_filter([$services['elearning'], $services['cbt'], $showKalender, $showUnduhan]));
@endphp
@if($quickCount)
<nav class="quick" aria-label="Akses cepat layanan digital">
    <div class="wrap" style="--quick-count: {{ $quickCount }}">
        @if($services['elearning'])
        <a href="{{ route('akademik') }}#layanan">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 9 12 4 2 9l10 5 10-5Z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/></svg>
            <div><b>E-Learning</b><span>Materi dan tugas kelas</span></div>
        </a>
        @endif
        @if($services['cbt'])
        <a href="{{ route('akademik') }}#cbt">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="m8 12 2.5 2.5L16 9"/></svg>
            <div><b>Ujian CBT</b><span>Masuk ke ruang ujian</span></div>
        </a>
        @endif
        @if($showKalender)
        <a href="{{ route('pengumuman') }}#kalender">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
            <div><b>Kalender akademik</b><span>Jadwal semester ini</span></div>
        </a>
        @endif
        @if($showUnduhan)
        <a href="{{ route('akademik') }}#unduhan">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v11m0 0-4-4m4 4 4-4"/><path d="M4 17v2a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-2"/></svg>
            <div><b>Unduhan</b><span>SK, jadwal, brosur</span></div>
        </a>
        @endif
    </div>
</nav>
@endif

<!-- Smansa dalam angka -->
@php
    $icons = [
        'jumlah_siswa' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
        'jumlah_guru' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>',
        'jumlah_tendik' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>',
        'lolos_ptn' => '<path d="M22 9 12 4 2 9l10 5 10-5Z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/>',
        'guru_serdik' => '<rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4M7 9h6M7 12h4"/>',
        'lulusan' => '<circle cx="12" cy="8" r="6"/><path d="M15.5 13 17 22l-5-3-5 3 1.5-9"/>',
        'tahun_berdiri' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
    ];
    $figures = collect(\App\Support\Sekolah::homeStats())
        ->filter(fn ($f) => \App\Support\Sekolah::filled($f['nilai']))
        ->map(fn ($f, $key) => $f + ['icon' => $icons[$key] ?? $icons['lulusan']]);
@endphp
<section class="figures" aria-labelledby="figures-title">
    <div class="wrap">
        <div class="figures-head" data-reveal>
            <span class="eyebrow">Smansa dalam angka</span>
            <h2 id="figures-title">Sekolah yang tumbuh dari tahun ke tahun</h2>
        </div>
        <ul class="stat-row" style="--stat-cols: {{ min(5, max(1, $figures->count())) }}">
            @foreach($figures as $fig)
            @php preg_match('/^(\D*?)([\d.,]+)(.*)$/u', trim($fig['nilai']), $m); @endphp
            <li data-reveal style="--d: {{ $loop->index * 90 }}ms">
                <p class="stat-num">
                    @if($m)
                    {{ $m[1] }}<span data-count="{{ (int) str_replace(['.', ','], '', $m[2]) }}" @if(!empty($fig['plain'])) data-plain @endif>{{ $m[2] }}</span>@if($m[3] !== '')<span class="stat-suffix">{{ $m[3] }}</span>@endif
                    @else
                    {{ $fig['nilai'] }}
                    @endif
                </p>
                <p class="stat-label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $fig['icon'] !!}</svg>
                    {{ $fig['label'] }}
                </p>
                <p class="stat-source">@if(!empty($fig['tahun']))<span class="stat-year">{{ $fig['tahun'] }}</span>@endif{{ $fig['sumber'] }}</p>
            </li>
            @endforeach
        </ul>
    </div>
</section>

<!-- Pengenalan singkat untuk calon siswa -->
<section class="intro-teaser">
    <div class="wrap">
        <div class="intro-card" data-reveal>
            <div>
                <span class="eyebrow">Sejak 1981 di Jl. Irian Jaya</span>
                <h2>Dari 4 ruang kelas menjadi sekolah Adiwiyata Nasional</h2>
                <p>Kenali sejarah Smansa, makna lambangnya, visi misi, dan enam alasan memilih belajar di sini.</p>
                <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center">
                    <a href="{{ route('profil') }}#kenapa" class="btn btn-sun">Kenapa memilih Smansa? &rarr;</a>
                    <a href="{{ route('kontak') }}#denah" class="btn btn-ghost">Kontak &amp; Denah 2D &rarr;</a>
                </div>
            </div>
            <ul class="intro-points">
                <li><b>88 siswa</b><span>lolos PTN 2025 lewat SNBP &amp; SNBT</span></li>
                <li><b>Juara 1 Jatim</b><span>Wirausaha Lingkungan Hidup Pramuka 2025</span></li>
            </ul>
        </div>
    </div>
</section>
