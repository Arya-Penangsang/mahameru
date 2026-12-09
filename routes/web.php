<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\Public\LandingController;
use App\Http\Controllers\Public\KatalogController;
use App\Http\Controllers\Public\AduanController;

// Auth Controllers
use App\Http\Controllers\Auth\LoginController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArsipController;
use App\Http\Controllers\Admin\KlasifikasiController;
use App\Http\Controllers\Admin\AduanController as AdminAduanController;
use App\Http\Controllers\Admin\VisitorController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ArsipHealthController;
use App\Http\Controllers\Admin\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes (MAHAMERU)
|--------------------------------------------------------------------------
*/

// ===== Gate Buku Tamu (Wajib untuk Pengunjung Umum) =====
Route::get('/buku-tamu', [LandingController::class, 'showGate'])->name('guestbook.gate');
Route::post('/buku-tamu', [LandingController::class, 'submitGate'])->name('guestbook.submit')->middleware('throttle:6,1');
Route::post('/buku-tamu/reset', [LandingController::class, 'resetGuest'])->name('guestbook.reset');

// ===== Modul Publik (Dilindungi Prasyarat Buku Tamu - Internal Otomatis Bypass) =====
Route::middleware(['guestbook'])->group(function () {
    Route::get('/', [LandingController::class, 'index'])->name('home');
    Route::get('/berita/{slug}', [LandingController::class, 'showPost'])->name('posts.show');

    Route::get('/arsip', [KatalogController::class, 'index'])->name('katalog.index');
    Route::get('/arsip/{id}', [KatalogController::class, 'show'])->name('katalog.show');
    Route::get('/arsip/thumb/{lampiran}', [KatalogController::class, 'thumbnail'])->name('katalog.thumb');
    Route::get('/arsip/berkas/{lampiran}', [KatalogController::class, 'preview'])->name('katalog.preview');
    Route::get('/arsip/unduh/{lampiran}', [KatalogController::class, 'download'])->name('katalog.download');

    Route::get('/aduan', [AduanController::class, 'create'])->name('aduan.create');
    Route::post('/aduan', [AduanController::class, 'store'])->name('aduan.store')->middleware('throttle:5,1');
    Route::get('/aduan/lacak', [AduanController::class, 'lacak'])->name('aduan.lacak');
});

// ===== Autentikasi Pengelola =====
Route::get('/captcha', [LoginController::class, 'generateCaptcha'])->name('captcha');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ===== Back-Office / Dashboard Petugas & Admin =====
Route::middleware(['auth'])->prefix('dashboard')->name('admin.')->group(function () {
    // Dashboard Utama
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ===== CMS: Modul Pengelolaan Konten =====
    // 1. Struktur Menu Depan
    Route::get('menu-depan', [MenuController::class, 'index'])->name('menus.index');
    Route::post('menu-depan', [MenuController::class, 'store'])->name('menus.store');
    Route::put('menu-depan/{menu}', [MenuController::class, 'update'])->name('menus.update');
    Route::patch('menu-depan/{menu}/toggle', [MenuController::class, 'toggle'])->name('menus.toggle');
    Route::delete('menu-depan/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');
    Route::post('menu-depan/reorder', [MenuController::class, 'reorder'])->name('menus.reorder');

    // 2. Berita & Artikel
    Route::resource('berita', PostController::class)->names('posts');

    // 3. Banner Slider Beranda
    Route::get('banner', [BannerController::class, 'index'])->name('banners.index');
    Route::post('banner', [BannerController::class, 'store'])->name('banners.store');
    Route::patch('banner/{banner}/toggle', [BannerController::class, 'toggle'])->name('banners.toggle');
    Route::delete('banner/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy');

    // 4. Pengaturan Website & Footer
    Route::get('pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::post('pengaturan', [SettingController::class, 'update'])->name('settings.update');

    // Manajemen Arsip & Audit Kelengkapan Berkas
    Route::get('arsip-kelengkapan', [ArsipHealthController::class, 'index'])->name('arsip.health');
    Route::get('arsip-kelengkapan/export', [ArsipHealthController::class, 'exportCsv'])->name('arsip.health.export');
    Route::post('arsip-kelengkapan/sync', [ArsipHealthController::class, 'syncExistingFiles'])->name('arsip.health.sync');
    Route::post('arsip-kelengkapan/batch-upload', [ArsipHealthController::class, 'batchUpload'])->name('arsip.health.batch');
    Route::post('arsip/{id}/restore', [ArsipController::class, 'restore'])->name('arsip.restore');
    Route::post('arsip/{id}/publish', [ArsipController::class, 'publish'])->name('arsip.publish');
    Route::post('arsip/{id}/draft', [ArsipController::class, 'draft'])->name('arsip.draft');
    Route::resource('arsip', ArsipController::class);
    Route::delete('arsip/lampiran/{lampiran}', [ArsipController::class, 'destroyLampiran'])->name('arsip.lampiran.destroy');
    Route::post('arsip/lampiran/{lampiran}/replace', [ArsipController::class, 'replaceLampiran'])->name('arsip.lampiran.replace');

    // Kode Klasifikasi (Role: klasifikasi, admin)
    Route::middleware(['role:klasifikasi,admin'])->group(function () {
        Route::resource('klasifikasi', KlasifikasiController::class)->except(['create', 'show', 'edit']);
    });

    // Pengaduan Masyarakat (Role: aduan, admin)
    Route::middleware(['role:aduan,admin'])->group(function () {
        Route::get('aduan', [AdminAduanController::class, 'index'])->name('aduan.index');
        Route::get('aduan/{aduan}', [AdminAduanController::class, 'show'])->name('aduan.show');
        Route::post('aduan/{aduan}/tanggapi', [AdminAduanController::class, 'tanggapi'])->name('aduan.tanggapi');
    });

    // Buku Tamu & Pengunjung
    Route::get('pengunjung', [VisitorController::class, 'index'])->name('visitor.index');

    // Laporan & Rekapitulasi Eksekutif
    Route::get('laporan', [ReportController::class, 'index'])->name('report.index');
    Route::get('laporan/cetak', [ReportController::class, 'print'])->name('report.print');

    // Manajemen Pengelola & Otoritas (Role: admin)
    Route::middleware(['role:admin'])->group(function () {
        Route::post('users/bulk-action', [UserController::class, 'bulkAction'])->name('users.bulk');
        Route::resource('users', UserController::class);
    });
});
