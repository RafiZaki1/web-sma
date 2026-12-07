<?php

/*
 * Dimuat dari bootstrap/app.php dengan prefix "api" dan grup middleware "web", sehingga
 * panel admin memakai login sesi yang sama dengan /admin dan semua POST dilindungi CSRF.
 */

use App\Http\Controllers\Admin\FactCheckAdminController;
use App\Http\Controllers\Public\FactCheckController;
use Illuminate\Support\Facades\Route;

Route::controller(FactCheckController::class)->prefix('fact-checks')->group(function () {
    Route::get('/', 'index')->name('api.fact-checks.index');
    // Prefix pada throttle wajib: tanpa itu semua route berbagi satu kuota per IP.
    Route::post('/precheck', 'precheck')->middleware('throttle:30,1,factcheck-precheck')->name('api.fact-checks.precheck');
    Route::post('/report', 'report')->middleware('throttle:5,1,factcheck-report')->name('api.fact-checks.report');
    Route::get('/{id}', 'show')->whereUuid('id')->name('api.fact-checks.show');
});

Route::controller(FactCheckAdminController::class)->middleware('auth')->prefix('admin')->name('api.admin.')->group(function () {
    Route::prefix('fact-checks')->group(function () {
        Route::get('/', 'index')->name('fact-checks.index');
        Route::post('/', 'store')->name('fact-checks.store');
        Route::get('/{factCheck}', 'show')->whereUuid('factCheck')->name('fact-checks.show');
        Route::put('/{factCheck}', 'update')->whereUuid('factCheck')->name('fact-checks.update');
        Route::post('/{factCheck}/publish', 'publish')->whereUuid('factCheck')->name('fact-checks.publish');
        Route::post('/{factCheck}/unpublish', 'unpublish')->whereUuid('factCheck')->name('fact-checks.unpublish');
        Route::delete('/{factCheck}', 'destroy')->whereUuid('factCheck')->name('fact-checks.destroy');
    });

    Route::get('/blocked-words', 'words')->name('blocked-words.index');
    Route::post('/blocked-words', 'storeWord')->name('blocked-words.store');
    Route::put('/blocked-words/{blockedWord}', 'updateWord')->whereNumber('blockedWord')->name('blocked-words.update');
    Route::delete('/blocked-words/{blockedWord}', 'destroyWord')->whereNumber('blockedWord')->name('blocked-words.destroy');

    Route::get('/blocked-domains', 'domains')->name('blocked-domains.index');
    Route::post('/blocked-domains', 'storeDomain')->name('blocked-domains.store');
    Route::put('/blocked-domains/{blockedDomain}', 'updateDomain')->whereNumber('blockedDomain')->name('blocked-domains.update');
    Route::delete('/blocked-domains/{blockedDomain}', 'destroyDomain')->whereNumber('blockedDomain')->name('blocked-domains.destroy');

    Route::get('/moderation-logs', 'moderationLogs')->name('moderation-logs.index');
});
