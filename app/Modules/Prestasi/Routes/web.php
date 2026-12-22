<?php

use App\Modules\Prestasi\Http\Controllers\Admin\AchievementController as AdminAchievementController;
use App\Modules\Prestasi\Http\Controllers\Admin\AchievementVerificationController;
use App\Modules\Prestasi\Http\Controllers\AchievementDocumentController;
use App\Modules\Prestasi\Http\Controllers\Dosen\AchievementReviewController;
use App\Modules\Prestasi\Http\Controllers\Mahasiswa\AchievementSubmissionController;
use App\Modules\Prestasi\Http\Controllers\Public\PublicAchievementController;
use Illuminate\Support\Facades\Route;

// Publik (tanpa login): hanya prestasi yang sudah dipublikasikan.
Route::prefix('prestasi-publik')->name('prestasi.public.')->group(function () {
    Route::get('/', [PublicAchievementController::class, 'index'])->name('index');
    Route::get('/{achievement}', [PublicAchievementController::class, 'show'])->name('show');
});

Route::middleware('auth')->prefix('prestasi')->name('prestasi.')->group(function () {
    Route::get('dokumen/{document}', [AchievementDocumentController::class, 'download'])->name('document.download');

    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/', [AchievementSubmissionController::class, 'index'])->name('index');
        Route::get('/buat', [AchievementSubmissionController::class, 'create'])->name('create');
        Route::post('/', [AchievementSubmissionController::class, 'store'])->name('store');
        Route::get('/{achievement}', [AchievementSubmissionController::class, 'show'])->name('show');
        Route::get('/{achievement}/ubah', [AchievementSubmissionController::class, 'edit'])->name('edit');
        Route::put('/{achievement}', [AchievementSubmissionController::class, 'update'])->name('update');
        Route::post('/{achievement}/kirim', [AchievementSubmissionController::class, 'submit'])->name('submit');
    });

    Route::middleware('role:dosen')->prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/', [AchievementReviewController::class, 'index'])->name('index');
        Route::get('/{achievement}', [AchievementReviewController::class, 'show'])->name('show');
        Route::post('/{achievement}/review', [AchievementReviewController::class, 'review'])->name('review');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminAchievementController::class, 'index'])->name('index');
        Route::get('/{achievement}', [AdminAchievementController::class, 'show'])->name('show');
        Route::post('/{achievement}/verifikasi', [AchievementVerificationController::class, 'verify'])->name('verify');
    });
});
