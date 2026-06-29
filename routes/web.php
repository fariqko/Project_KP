<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiteContentController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\EventController;

Route::view('/',          'pages.home')->name('home');
Route::view('/profil',    'pages.profil')->name('profil');
Route::view('/program',   'pages.program')->name('program');
Route::view('/kesiswaan', 'pages.kesiswaan')->name('kesiswaan');
Route::view('/ppdb',      'pages.ppdb')->name('ppdb');
Route::view('/kontak',    'pages.kontak')->name('kontak');
Route::get('/event',   [EventController::class, 'publik'])->name('event');
Route::get('/galeri',  [GaleriController::class, 'publik'])->name('galeri');

Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->middleware('throttle:3,60')->name('pendaftaran.store');
Route::post('/formulir/upload', [PendaftaranController::class, 'uploadFormulir'])->middleware('throttle:3,60')->name('formulir.upload');
Route::get('/cek-status', [PendaftaranController::class, 'cekStatus'])->name('cek-status');

// Admin auth
Route::get('/admin/login',  [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout',[AdminController::class, 'logout'])->name('admin.logout');

// ─── Admin Protected — semua role (admin & kepsek) masuk sini ─────────────────
Route::middleware('auth:admin')->group(function () {

    // Dashboard — semua role bisa akses
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Export CSV — permission: export pendaftaran (admin & kepsek)
    Route::get('/admin/pendaftaran/export', [AdminController::class, 'exportCsv'])
        ->middleware('permission:export pendaftaran')
        ->name('admin.pendaftaran.export');

    // Pendaftaran PPDB — permission: manage pendaftaran (admin only)
    Route::middleware('permission:manage pendaftaran')->group(function () {
        Route::get('/admin/pendaftaran', [PendaftaranController::class, 'index'])->name('admin.pendaftaran');
        Route::get('/admin/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'show'])->name('admin.pendaftaran.show');
        Route::get('/admin/pendaftaran/{pendaftaran}/edit', [PendaftaranController::class, 'edit'])->name('admin.pendaftaran.edit');
        Route::put('/admin/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'update'])->name('admin.pendaftaran.update');
        Route::patch('/admin/pendaftaran/{pendaftaran}/status', [PendaftaranController::class, 'updateStatus'])->name('admin.pendaftaran.status');
        Route::delete('/admin/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'destroy'])->name('admin.pendaftaran.destroy');
    });

    // CMS Konten — permission: manage cms (admin only)
    Route::middleware('permission:manage cms')->group(function () {
        Route::get('/admin/cms', [SiteContentController::class, 'index'])->name('admin.cms.index');
        Route::get('/admin/cms/{page}', [SiteContentController::class, 'edit'])->name('admin.cms.edit');
        Route::post('/admin/cms/{page}', [SiteContentController::class, 'update'])->name('admin.cms.update');
    });

    // Galeri — permission: manage galeri (admin only)
    Route::middleware('permission:manage galeri')->group(function () {
        Route::get('/admin/galeri', [GaleriController::class, 'index'])->name('admin.galeri.index');
        Route::post('/admin/galeri', [GaleriController::class, 'store'])->name('admin.galeri.store');
        Route::delete('/admin/galeri/{galeri}', [GaleriController::class, 'destroy'])->name('admin.galeri.destroy');
    });

    // Event — permission: manage event (admin only)
    Route::middleware('permission:manage event')->group(function () {
        Route::get('/admin/event', [EventController::class, 'index'])->name('admin.event.index');
        Route::get('/admin/event/create', [EventController::class, 'create'])->name('admin.event.create');
        Route::post('/admin/event', [EventController::class, 'store'])->name('admin.event.store');
        Route::get('/admin/event/{event}/edit', [EventController::class, 'edit'])->name('admin.event.edit');
        Route::put('/admin/event/{event}', [EventController::class, 'update'])->name('admin.event.update');
        Route::delete('/admin/event/{event}', [EventController::class, 'destroy'])->name('admin.event.destroy');
    });
});
