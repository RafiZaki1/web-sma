<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Panel Admin') — SMAN 1 Kota Mojokerto</title>
    <link rel="icon" href="/images/logo-smansa.png">
    <link rel="preload" href="/fonts/plus-jakarta-sans.woff2" as="font" type="font/woff2" crossorigin>
    @include('admin.partials.styles')
</head>
<body>
@auth
@php
    $user = auth()->user();
    $initials = collect(preg_split('/\s+/', trim($user->name ?: 'Admin')))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $inboxNew = \App\Models\SpmbInquiry::where('status', 'Baru')->count();
    $resources = \App\Admin\AdminResources::all();
    $res = fn (string $key, string $icon) => ['label' => $resources[$key]['label'], 'href' => route('admin.resource.index', $key), 'icon' => $icon, 'on' => request()->route('resource') === $key];
    $menu = [
        'Menu Utama' => [
            ['label' => 'Dashboard', 'href' => route('admin.dashboard'), 'icon' => 'dashboard', 'on' => request()->routeIs('admin.dashboard')],
        ],
        'Kelola Konten' => [
            ['label' => 'Berita', 'href' => route('admin.news.index'), 'icon' => 'news', 'on' => request()->routeIs('admin.news.*')],
            $res('pengumuman', 'alert'),
            $res('prestasi', 'trophy'),
            $res('guru', 'users'),
            $res('agenda', 'calendar'),
            ['label' => 'Cek Kelulusan', 'href' => route('admin.kelulusan.index'), 'icon' => 'check', 'on' => request()->routeIs('admin.kelulusan.*'),
                'badge' => \App\Models\Setting::get('show_kelulusan') === '1' ? 'ON' : null],
            $res('slider-hero', 'image'),
            $res('galeri', 'image'),
            $res('ekskul', 'run'),
            $res('dokumen', 'file'),
            $res('faq', 'file'),
        ],
        'Profil & Fasilitas' => [
            ['label' => 'Beranda & Statistik', 'href' => route('admin.home-content.edit'), 'icon' => 'sliders', 'on' => request()->routeIs('admin.home-content.*')],
            ['label' => 'Visi, Misi & Profil', 'href' => route('admin.profile-content.edit'), 'icon' => 'file', 'on' => request()->routeIs('admin.profile-content.*')],
            $res('sarpras', 'image'),
            $res('struktur', 'users'),
            $res('sejarah', 'calendar'),
            $res('layanan-alumni', 'check'),
        ],
        'SPMB' => [
            $res('jalur-spmb', 'route'),
            $res('inbox-spmb', 'inbox') + ['badge' => $inboxNew ? $inboxNew.' baru' : null],
            ['label' => 'Info & Link SPMB', 'href' => route('admin.spmb-links.edit'), 'icon' => 'sliders', 'on' => request()->routeIs('admin.spmb-links.*')],
        ],
        'Layanan Publik' => [
            $res('kotak-pertanyaan', 'inbox') + ['badge' => ($n = rescue(fn () => \App\Models\QuestionBoxMessage::where('status', 'Baru')->count(), 0, false)) ? $n.' baru' : null],
            $res('ppid-masuk', 'inbox') + ['badge' => ($n = \App\Models\InformationRequest::where('status', 'Baru')->count()) ? $n.' baru' : null],
            $res('pengaduan', 'alert') + ['badge' => ($n = \App\Models\Complaint::where('status', 'Diterima')->count()) ? $n.' baru' : null],
            $res('tracer-study', 'users'),
            ['label' => 'Cek Fakta', 'href' => route('admin.factcheck'), 'icon' => 'check', 'on' => request()->routeIs('admin.factcheck'),
                // rescue: panel lain tetap bisa dibuka bila migrasi Cek Fakta belum dijalankan.
                'badge' => ($n = rescue(fn () => \App\Models\FactCheck::pending()->count(), 0, false)) ? $n.' antre' : null],
        ],
        'Sistem' => [
            $res('menu', 'menu'),
            ['label' => 'Tampil / Sembunyikan', 'href' => route('admin.visibility.edit'), 'icon' => 'sliders', 'on' => request()->routeIs('admin.visibility.*')],
            ['label' => 'Pengaturan Sekolah', 'href' => route('admin.settings.edit'), 'icon' => 'sliders', 'on' => request()->routeIs('admin.settings.*')],
            ['label' => 'Akun & Kata Sandi', 'href' => route('admin.password.edit'), 'icon' => 'key', 'on' => request()->routeIs('admin.password.*')],
            ['label' => 'Lihat Website', 'href' => route('home'), 'icon' => 'external', 'on' => false, 'external' => true],
        ],
    ];
@endphp
<div class="app-shell">
    <div class="sidebar-overlay" data-sidebar-close aria-hidden="true"></div>

    <aside class="app-sidebar" id="admin-sidebar" aria-label="Menu admin">
        <div class="sidebar-header">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                <img src="/images/logo-smansa.png" alt="" width="42" height="42">
                <span><strong>SMAN 1 Mojokerto</strong><small>Panel Admin</small></span>
            </a>
            <button type="button" class="sidebar-close-btn" data-sidebar-close aria-label="Tutup menu"><x-admin.icon name="x" :size="18" /></button>
        </div>

        <nav class="sidebar-nav-scroll">
            @foreach($menu as $group => $items)
                <p class="sidebar-section-title">{{ $group }}</p>
                <ul class="sidebar-menu">
                    @foreach($items as $item)
                        <li>
                            <a href="{{ $item['href'] }}" @class(['sidebar-menu-btn', 'active' => $item['on']])
                               @if($item['on']) aria-current="page" @endif
                               @if(!empty($item['external'])) target="_blank" rel="noopener" @endif>
                                <x-admin.icon :name="$item['icon']" />
                                <span>{{ $item['label'] }}</span>
                                @if(!empty($item['badge']))<span class="sidebar-menu-badge">{{ $item['badge'] }}</span>@endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </nav>
        <script>
        (() => {
            const nav = document.querySelector('.sidebar-nav-scroll');
            if (!nav) return;
            const key = 'admin_sidebar_scroll';
            const saved = sessionStorage.getItem(key);
            if (saved !== null) {
                nav.scrollTop = parseInt(saved, 10) || 0;
            } else {
                nav.querySelector('.sidebar-menu-btn.active')?.scrollIntoView({ block: 'nearest' });
            }
            const save = () => sessionStorage.setItem(key, String(nav.scrollTop));
            nav.addEventListener('scroll', save, { passive: true });
            nav.addEventListener('click', (e) => { if (e.target.closest('a')) save(); });

            // Juga pertahankan posisi scroll halaman admin saat menyimpan/memperbarui di halaman yang sama.
            const pageKey = 'admin_scroll_' + location.pathname;
            const lastPathKey = 'admin_last_path';
            const samePath = sessionStorage.getItem(lastPathKey) === location.pathname;
            const savedY = sessionStorage.getItem(pageKey);
            if (!location.hash && samePath && savedY !== null) {
                const y = parseInt(savedY, 10) || 0;
                if (y > 0) requestAnimationFrame(() => window.scrollTo(0, y));
            }
            sessionStorage.setItem(lastPathKey, location.pathname);
            const savePage = () => {
                sessionStorage.setItem(pageKey, String(window.scrollY || 0));
                sessionStorage.setItem(lastPathKey, location.pathname);
            };
            window.addEventListener('pagehide', savePage);
            document.addEventListener('submit', savePage, true);
        })();
        </script>

        <div class="sidebar-footer">
            <span class="sidebar-user-avatar" aria-hidden="true">{{ $initials ?: 'A' }}</span>
            <span style="min-width:0">
                <span class="sidebar-user-name">{{ $user->name }}</span>
                <span class="sidebar-user-role">Administrator</span>
            </span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="sidebar-logout-btn" aria-label="Keluar" title="Keluar"><x-admin.icon name="logout" :size="18" /></button>
            </form>
        </div>
    </aside>

    <div class="app-content">
        <header class="app-topbar">
            <div class="app-topbar__left">
                <button type="button" data-sidebar-open aria-label="Buka menu" aria-controls="admin-sidebar" aria-expanded="false"><x-admin.icon name="menu" /></button>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                    <img src="/images/logo-smansa.png" alt="" width="34" height="34">
                    <span><strong>SMAN 1 Mojokerto</strong><small>Panel Admin</small></span>
                </a>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" aria-label="Keluar" title="Keluar"><x-admin.icon name="logout" :size="18" /></button>
            </form>
        </header>

        <main class="app-main">
            @if(session('status'))<div class="flash" role="status"><x-admin.icon name="check" :size="18" />{{ session('status') }}</div>@endif
            @if(session('error'))<div class="app-card card-pad err" role="alert" style="margin-bottom:18px">{{ session('error') }}</div>@endif
            @if(\App\Http\Controllers\Admin\DatabaseController::hasPending())
                <div class="app-card card-pad" role="alert" style="margin-bottom:18px;display:flex;flex-wrap:wrap;gap:14px;align-items:center;justify-content:space-between">
                    <div><strong>Database perlu diperbarui.</strong><div class="hint">Ada fitur baru yang butuh tabel baru. Isi yang sudah ada tidak dihapus.</div></div>
                    <form method="POST" action="{{ route('admin.database.update') }}">
                        @csrf
                        <button type="submit" class="adm-btn adm-btn--normal">Perbarui database</button>
                    </form>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script>
(() => {
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    const opener = document.querySelector('[data-sidebar-open]');
    const setOpen = (open) => {
        sidebar.classList.toggle('is-open', open);
        overlay.classList.toggle('is-open', open);
        opener?.setAttribute('aria-expanded', String(open));
        document.body.style.overflow = open ? 'hidden' : '';
    };
    opener?.addEventListener('click', () => setOpen(true));
    document.querySelectorAll('[data-sidebar-close]').forEach((el) => el.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (e) => e.key === 'Escape' && setOpen(false));
})();
// Foto yang filenya tidak ada di server ini diganti logo, bukan ikon rusak.
(() => {
    const replace = (img) => {
        if (img.dataset.fallback) return;
        img.dataset.fallback = '1';
        img.src = '/images/logo-smansa.webp';
        img.style.objectFit = 'contain';
        img.title = 'File foto tidak ditemukan. Buka Ubah lalu pilih fotonya lagi.';
    };
    document.addEventListener('error', (e) => e.target.tagName === 'IMG' && replace(e.target), true);
    // Gambar yang sudah gagal sebelum skrip ini jalan.
    [...document.images].filter((i) => i.getAttribute('src') && i.complete && !i.naturalWidth).forEach(replace);
})();
</script>
@if(\App\Support\Uploads::disk() === 'database')
<script>
// Foto diperkecil di browser sebelum dikirim: server online membatasi ukuran kiriman dan tidak bisa mengolah gambar.
(() => {
    const limit = {{ \App\Support\Uploads::maxDatabaseBytes() }};

    const shrink = async (file) => {
        const image = await createImageBitmap(file, { imageOrientation: 'from-image' });
        const scale = Math.min(1, 1600 / Math.max(image.width, image.height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(image.width * scale);
        canvas.height = Math.round(image.height * scale);
        canvas.getContext('2d').drawImage(image, 0, 0, canvas.width, canvas.height);
        const encode = (type) => new Promise((done) => canvas.toBlob(done, type, 0.82));
        let blob = await encode('image/webp');
        // Browser tanpa WebP mengembalikan PNG; JPEG jauh lebih kecil, kecuali untuk PNG transparan.
        if (blob.type !== 'image/webp' && file.type === 'image/jpeg') blob = await encode('image/jpeg');
        if (blob.size >= file.size) return file;
        return new File([blob], file.name.replace(/\.[^.]+$/, '') + '.' + blob.type.split('/')[1], { type: blob.type });
    };

    document.addEventListener('change', async (event) => {
        const input = event.target;
        if (input.type !== 'file' || !input.files[0]) return;
        const buttons = [...(input.form?.querySelectorAll('[type=submit]') ?? [])];
        buttons.forEach((b) => (b.disabled = true));
        try {
            if (/^image\/(jpeg|png|webp)$/.test(input.files[0].type)) {
                const list = new DataTransfer();
                list.items.add(await shrink(input.files[0]));
                input.files = list.files;
            }
        } catch {
            // Gagal mengolah: kirim berkas asli, batas ukuran di bawah tetap berlaku.
        }
        if (input.files[0] && input.files[0].size > limit) {
            alert('Berkas terlalu besar. Maksimal ' + (limit / 1048576).toFixed(1).replace('.', ',') + ' MB di server online.');
            input.value = '';
        }
        buttons.forEach((b) => (b.disabled = false));
    });
})();
</script>
@endif
@stack('scripts')
@else
    @yield('content')
@endauth
</body>
</html>
