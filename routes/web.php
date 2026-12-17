<?php

use App\Admin\AdminResources;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GraduationController as AdminGraduationController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\CronController;
use App\Http\Controllers\DenahController;
use App\Http\Controllers\GraduationCheckController;
use App\Http\Controllers\PublicServiceController;
use App\Http\Controllers\SchoolPortalController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Orang sering mengetik /login; arahkan ke halaman masuk admin.
Route::redirect('/login', '/admin/login');

Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    });

    Route::middleware('auth')->name('admin.')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::post('/perbarui-database', \App\Http\Controllers\Admin\DatabaseController::class)->name('database.update')->middleware('throttle:5,1');
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('berita', NewsController::class)
            ->parameters(['berita' => 'news'])
            ->except('show')
            ->names('news');
        Route::post('/berita-impor', [SettingsController::class, 'importNews'])->name('news.import')->middleware('throttle:3,1');

        // Halaman moderasi; datanya diambil dari /api/admin/* (routes/api.php).
        Route::view('/cek-fakta', 'admin.factcheck')->name('factcheck');

        Route::prefix('kelulusan')->name('kelulusan.')->group(function () {
            Route::get('/', [AdminGraduationController::class, 'index'])->name('index');
            Route::put('/pengaturan', [AdminGraduationController::class, 'updateSettings'])->name('settings');
            Route::post('/impor', [AdminGraduationController::class, 'import'])->name('import');
            Route::get('/template', [AdminGraduationController::class, 'template'])->name('template');
            Route::delete('/kosongkan', [AdminGraduationController::class, 'clear'])->name('clear');
            Route::delete('/{record}', [AdminGraduationController::class, 'destroy'])->whereNumber('record')->name('destroy');
        });

        Route::get('/pengaduan-lampiran/{id}', [PublicServiceController::class, 'attachment'])->whereNumber('id')->name('complaint.attachment');

        Route::get('/akun', [AuthController::class, 'editPassword'])->name('password.edit');
        Route::put('/akun', [AuthController::class, 'updatePassword'])->name('password.update');

        Route::get('/pengaturan', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [SettingsController::class, 'update'])->name('settings.update');
        Route::get('/beranda', [SiteContentController::class, 'editHome'])->name('home-content.edit');
        Route::put('/beranda', [SiteContentController::class, 'updateHome'])->name('home-content.update');
        Route::get('/profil-sekolah', [SiteContentController::class, 'editProfile'])->name('profile-content.edit');
        Route::put('/profil-sekolah', [SiteContentController::class, 'updateProfile'])->name('profile-content.update');
        Route::get('/link-spmb', [SettingsController::class, 'editSpmbLinks'])->name('spmb-links.edit');
        Route::put('/link-spmb', [SettingsController::class, 'updateSpmbLinks'])->name('spmb-links.update');
        Route::get('/tampilan', [SettingsController::class, 'editVisibility'])->name('visibility.edit');
        Route::put('/tampilan', [SettingsController::class, 'updateVisibility'])->name('visibility.update');
        Route::patch('/ppid-visibilitas', [SettingsController::class, 'togglePpid'])->name('ppid.toggle');
        Route::patch('/guru-zoom-visibilitas', [SettingsController::class, 'toggleGuruZoom'])->name('guru-zoom.toggle');

        $resources = implode('|', array_keys(AdminResources::all()));
        Route::controller(ResourceController::class)
            ->prefix('{resource}')
            ->where(['resource' => $resources, 'id' => '[0-9]+'])
            ->name('resource.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/tambah', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{id}/ubah', 'edit')->name('edit');
                Route::put('/{id}', 'update')->name('update');
                Route::patch('/{id}/status', 'updateStatus')->name('status');
                Route::delete('/{id}', 'destroy')->name('destroy');
            });
    });
});

Route::controller(SchoolPortalController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/profil', 'profil')->name('profil');
    Route::get('/akademik', 'akademik')->name('akademik');
    Route::get('/kesiswaan', 'kesiswaan')->name('kesiswaan');
    Route::get('/ekstrakurikuler', 'ekskul')->name('ekskul');
    Route::get('/humas', 'humas')->name('humas');
    Route::get('/administrasi', 'administrasi')->name('administrasi');
    Route::get('/guru', 'guru')->name('guru');
    Route::get('/prestasi', 'prestasi')->name('prestasi');
    Route::get('/pengumuman', 'pengumuman')->name('pengumuman');
    Route::get('/berita', 'beritaIndex')->name('berita.index');
    Route::get('/berita/{slug}/selengkapnya', 'beritaFull')->name('berita.full');
    Route::get('/berita/{slug}', 'beritaShow')->name('berita.show');
    Route::get('/spmb', 'spmb')->name('spmb');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/kotak-pertanyaan', 'kotakPertanyaan')->name('kotak-pertanyaan');
    Route::post('/kotak-pertanyaan', 'storeKotakPertanyaan')->middleware('throttle:6,1')->name('kotak-pertanyaan.store');
    Route::get('/kontak', 'kontak')->name('kontak');
    Route::get('/tentang-proposal', 'proposal')->name('proposal');
    Route::get('/admin-demo', 'adminDemo')->name('admin-demo');
    Route::get('/peta-situs', 'petaSitus')->name('peta-situs');

    // Interactive JSON endpoints consumed by Vue 3 components
    Route::get('/api/portal/search', 'apiSearch')->name('api.search');
    Route::post('/api/portal/spmb-inquiry', 'apiStoreInquiry')->name('api.spmb.inquiry')->middleware('throttle:5,10');
});

Route::controller(PublicServiceController::class)->group(function () {
    Route::get('/ppid', 'ppid')->name('ppid');
    Route::post('/ppid', 'storePpid')->middleware('throttle:5,1')->name('ppid.store');
    Route::get('/pengaduan', 'pengaduan')->name('pengaduan');
    Route::post('/pengaduan', 'storePengaduan')->middleware('throttle:5,1')->name('pengaduan.store');
    Route::get('/layanan-alumni', 'alumni')->name('alumni');
    Route::post('/layanan-alumni/tracer-study', 'storeTracer')->middleware('throttle:5,1')->name('alumni.tracer');
    Route::get('/sarana-prasarana', 'sarpras')->name('sarpras');
    Route::get('/terkirim', 'terkirim')->name('layanan.terkirim');
    Route::get('/api/layanan/status', 'ticketStatus')->middleware('throttle:60,1')->name('api.layanan.status');
});

Route::view('/cek-fakta', 'pages.cek-fakta')->name('cek-fakta');

Route::get('/denah', [DenahController::class, 'index'])->name('denah');
Route::get('/api/denah/rute', [DenahController::class, 'route'])->name('api.denah.route');
Route::post('/api/kelulusan/cek', [GraduationCheckController::class, 'check'])->middleware('throttle:10,1')->name('api.kelulusan.check');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

// External scheduler (e.g. hosting panel cron hitting a URL): GET with "Authorization: Bearer <CRON_SECRET>".
Route::get('/cron/import-news', CronController::class)->middleware('throttle:10,1')->name('cron.import-news');
// One-time database setup on hosts without a shell (POST, same bearer secret). CSRF-exempt in bootstrap/app.php.
Route::post('/cron/setup', [CronController::class, 'setup'])->middleware('throttle:3,1')->name('cron.setup');
