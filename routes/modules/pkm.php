<?php

use App\Modules\PKM\Controllers\Admin\PkmPeriodController;
use App\Modules\PKM\Controllers\Admin\PkmSchemeController;
use App\Modules\PKM\Controllers\Admin\PkmSelectionController;
use App\Modules\PKM\Controllers\Admin\PkmVerificationController;
use App\Modules\PKM\Controllers\Dosen\PkmSupervisionController;
use App\Modules\PKM\Controllers\Mahasiswa\PkmSubmissionController;
use App\Modules\PKM\Controllers\Mahasiswa\PkmTeamController;
use App\Modules\PKM\Controllers\PkmDocumentController;
use App\Modules\PKM\Controllers\Public\PublicPkmController;
use Illuminate\Support\Facades\Route;

Route::get('pkm-publik', [PublicPkmController::class, 'index'])->name('pkm.public.index');

Route::middleware('auth')->prefix('pkm')->name('pkm.')->group(function () {
    Route::get('dokumen/{document}', [PkmDocumentController::class, 'download'])->name('document.download');

    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/', [PkmTeamController::class, 'index'])->name('index');
        Route::get('/tim/buat', [PkmTeamController::class, 'create'])->name('team.create');
        Route::post('/tim', [PkmTeamController::class, 'store'])->name('team.store');
        Route::get('/tim/{team}', [PkmTeamController::class, 'show'])->name('team.show');

        Route::get('/tim/{team}/proposal/buat', [PkmSubmissionController::class, 'create'])->name('submission.create');
        Route::post('/tim/{team}/proposal', [PkmSubmissionController::class, 'store'])->name('submission.store');
        Route::get('/proposal/{submission}', [PkmSubmissionController::class, 'show'])->name('submission.show');
        Route::get('/proposal/{submission}/ubah', [PkmSubmissionController::class, 'edit'])->name('submission.edit');
        Route::put('/proposal/{submission}', [PkmSubmissionController::class, 'update'])->name('submission.update');
        Route::post('/proposal/{submission}/kirim', [PkmSubmissionController::class, 'submit'])->name('submission.submit');
    });

    Route::middleware('role:dosen')->prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/', [PkmSupervisionController::class, 'index'])->name('supervision');
        Route::get('/{submission}', [PkmSupervisionController::class, 'show'])->name('show');
        Route::post('/{submission}/review', [PkmSupervisionController::class, 'review'])->name('review');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/skema', [PkmSchemeController::class, 'index'])->name('scheme.index');
        Route::post('/skema', [PkmSchemeController::class, 'store'])->name('scheme.store');
        Route::delete('/skema/{scheme}', [PkmSchemeController::class, 'destroy'])->name('scheme.destroy');
        Route::get('/periode', [PkmPeriodController::class, 'index'])->name('period.index');
        Route::post('/periode', [PkmPeriodController::class, 'store'])->name('period.store');
        Route::delete('/periode/{period}', [PkmPeriodController::class, 'destroy'])->name('period.destroy');

        Route::get('/', [PkmVerificationController::class, 'index'])->name('index');
        Route::get('/{submission}', [PkmVerificationController::class, 'show'])->name('show');
        Route::post('/{submission}/verifikasi', [PkmVerificationController::class, 'verify'])->name('verify');
        Route::post('/{submission}/seleksi-internal', [PkmSelectionController::class, 'internal'])->name('selection.internal');
        Route::post('/{submission}/seleksi-eksternal', [PkmSelectionController::class, 'external'])->name('selection.external');
    });
});
