<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Operator\CmsController;
use App\Http\Controllers\Operator\InsightsController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('pengumuman', AnnouncementController::class)
            ->except('show')
            ->parameters(['pengumuman' => 'announcement'])
            ->names('announcements');
    });

    Route::middleware('role:admin')->prefix('operator')->name('operator.')->group(function () {
        Route::get('/dashboard', [CmsController::class, 'dashboard'])->name('dashboard');
        Route::get('/laporan', [InsightsController::class, 'index'])->name('reports.index');
        Route::get('/laporan/pdf', [InsightsController::class, 'export'])->name('reports.export');
        Route::get('/pengaturan', [CmsController::class, 'settings'])->name('settings');
        Route::put('/pengaturan', [CmsController::class, 'updateSettings'])->name('settings.update');
        Route::get('/berita', [CmsController::class, 'news'])->name('news.index');
        Route::get('/berita/tambah', [CmsController::class, 'newsCreate'])->name('news.create');
        Route::post('/berita', [CmsController::class, 'newsStore'])->name('news.store');
        Route::get('/berita/{news}/ubah', [CmsController::class, 'newsEdit'])->name('news.edit');
        Route::put('/berita/{news}', [CmsController::class, 'newsUpdate'])->name('news.update');
        Route::delete('/berita/{news}', [CmsController::class, 'newsDestroy'])->name('news.destroy');
        Route::controller(\App\Http\Controllers\Operator\ScheduleController::class)->prefix('jadwal')->name('schedule.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'save')->name('store');
            Route::put('/{competition}', 'save')->name('update');
            Route::delete('/{competition}', 'destroy')->name('destroy');
        });
        Route::post('/konten/{type}/massal', [\App\Http\Controllers\Operator\ContentController::class, 'bulk'])->whereIn('type', ['berita', 'pengumuman'])->name('content.bulk');
        Route::get('/cms/{section}', [CmsController::class, 'section'])->name('cms.section');
        Route::post('/cms/{section}', [CmsController::class, 'sectionStore'])->name('cms.store');
        Route::put('/cms/{section}/{id}', [CmsController::class, 'sectionUpdate'])->name('cms.update');
        Route::delete('/cms/{section}/{id}', [CmsController::class, 'sectionDestroy'])->name('cms.destroy');
    });
});
