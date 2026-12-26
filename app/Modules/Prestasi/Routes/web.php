<?php

use App\Http\Controllers\Operator\ResourceController;
use App\Modules\Prestasi\Http\Controllers\PublicAchievementController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::get('prestasi-publik', [PublicAchievementController::class, 'index'])->name('prestasi.public.index');
    Route::get('prestasi-publik/{achievement}', [PublicAchievementController::class, 'show'])->name('prestasi.public.show')->whereNumber('achievement');

    Route::middleware(['auth', 'operator', 'idle'])->prefix('prestasi/admin')->name('prestasi.admin.')->group(function () {
        Route::get('/', [ResourceController::class, 'index'])->name('index')->defaults('resource', 'prestasi');
        Route::get('{id}', [ResourceController::class, 'edit'])->name('show')->whereNumber('id')->defaults('resource', 'prestasi');
    });
});
