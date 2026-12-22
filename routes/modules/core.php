<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DocumentCenterController;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Operator\CmsController;
use Illuminate\Support\Facades\Route;

// Fitur lintas modul: profil, notifikasi, pencarian, riwayat aktivitas, pusat dokumen, laporan, pengelolaan admin.
Route::middleware('auth')->group(function () {
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/notifikasi/{id}/baca', [NotificationController::class, 'read'])->name('notifications.read');

    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/kata-sandi', [ProfileController::class, 'password'])->name('profile.password');

    Route::get('/cari', GlobalSearchController::class)->name('search');
    Route::get('/aktivitas', [ActivityController::class, 'index'])->name('activity.index');
    Route::get('/dokumen', [DocumentCenterController::class, 'index'])->middleware('role:mahasiswa')->name('documents.index');

    Route::middleware('role:admin,petugas_prodi,petugas_dekanat')->group(function () {
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/ekspor', [ReportController::class, 'export'])->name('reports.export');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('pengguna', UserController::class)->only(['index', 'create', 'store', 'edit', 'update'])->parameters(['pengguna' => 'user'])->names('users');
        Route::resource('pengumuman', AnnouncementController::class)->except('show')->parameters(['pengumuman' => 'announcement'])->names('announcements');
    });

    Route::middleware('role:admin')->prefix('operator')->name('operator.')->group(function () {
        Route::get('/dashboard', [CmsController::class, 'dashboard'])->name('dashboard');
        Route::get('/pengaturan', [CmsController::class, 'settings'])->name('settings');
        Route::put('/pengaturan', [CmsController::class, 'updateSettings'])->name('settings.update');
        Route::get('/berita', [CmsController::class, 'news'])->name('news.index');
        Route::get('/berita/tambah', [CmsController::class, 'newsCreate'])->name('news.create');
        Route::post('/berita', [CmsController::class, 'newsStore'])->name('news.store');
        Route::get('/berita/{news}/ubah', [CmsController::class, 'newsEdit'])->name('news.edit');
        Route::put('/berita/{news}', [CmsController::class, 'newsUpdate'])->name('news.update');
        Route::delete('/berita/{news}', [CmsController::class, 'newsDestroy'])->name('news.destroy');
        Route::get('/cms/{section}', [CmsController::class, 'section'])->name('cms.section');
        Route::post('/cms/{section}', [CmsController::class, 'sectionStore'])->name('cms.store');
        Route::put('/cms/{section}/{id}', [CmsController::class, 'sectionUpdate'])->name('cms.update');
        Route::delete('/cms/{section}/{id}', [CmsController::class, 'sectionDestroy'])->name('cms.destroy');
    });
});
