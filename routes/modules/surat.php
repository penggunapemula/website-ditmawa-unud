<?php

use App\Modules\Surat\Controllers\Admin\LetterController as AdminLetterController;
use App\Modules\Surat\Controllers\Admin\LetterTemplateController;
use App\Modules\Surat\Controllers\Admin\LetterTypeController;
use App\Modules\Surat\Controllers\Admin\SignatoryController;
use App\Modules\Surat\Controllers\Dekanat\LetterController as DekanatLetterController;
use App\Modules\Surat\Controllers\Dosen\LetterController as DosenLetterController;
use App\Modules\Surat\Controllers\LetterDocumentController;
use App\Modules\Surat\Controllers\Mahasiswa\LetterController as MahasiswaLetterController;
use App\Modules\Surat\Controllers\Prodi\LetterController as ProdiLetterController;
use App\Modules\Surat\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

// Verifikasi keaslian dokumen: publik (dituju QR Code), dibatasi laju akses.
Route::prefix('verifikasi')->name('surat.verify')->middleware('throttle:60,1')->group(function () {
    Route::get('/', [VerificationController::class, 'index'])->name('.index');
    Route::post('/', [VerificationController::class, 'lookup'])->name('.lookup');
    Route::get('/{token}', [VerificationController::class, 'show'])->where('token', '[A-Za-z0-9]+')->name('');
});

Route::middleware('auth')->prefix('surat')->name('surat.')->group(function () {
    // Dokumen (otorisasi dilakukan di policy).
    Route::get('berkas/{document}', [LetterDocumentController::class, 'download'])->whereNumber('document')->name('document.download');
    Route::get('{submission}/pdf', [LetterDocumentController::class, 'preview'])->whereNumber('submission')->name('pdf');
    Route::get('{submission}/unduh', [LetterDocumentController::class, 'final'])->whereNumber('submission')->name('final');

    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/', [MahasiswaLetterController::class, 'index'])->name('index');
        Route::get('/buat', [MahasiswaLetterController::class, 'create'])->name('create');
        Route::post('/', [MahasiswaLetterController::class, 'store'])->name('store');
        Route::get('/{submission}', [MahasiswaLetterController::class, 'show'])->whereNumber('submission')->name('show');
        Route::get('/{submission}/status', [MahasiswaLetterController::class, 'status'])->whereNumber('submission')->name('status');
        Route::get('/{submission}/ubah', [MahasiswaLetterController::class, 'edit'])->whereNumber('submission')->name('edit');
        Route::put('/{submission}', [MahasiswaLetterController::class, 'update'])->whereNumber('submission')->name('update');
        Route::post('/{submission}/batal', [MahasiswaLetterController::class, 'cancel'])->whereNumber('submission')->name('cancel');
    });

    foreach (['prodi' => [ProdiLetterController::class, 'petugas_prodi'], 'dekanat' => [DekanatLetterController::class, 'petugas_dekanat']] as $area => [$controller, $role]) {
        Route::middleware("role:{$role}")->prefix($area)->name("{$area}.")->group(function () use ($controller) {
            Route::get('/', [$controller, 'index'])->name('index');
            Route::get('/{submission}', [$controller, 'show'])->whereNumber('submission')->name('show');
            Route::post('/{submission}/teruskan', [$controller, 'forward'])->whereNumber('submission')->name('forward');
            Route::post('/{submission}/revisi', [$controller, 'revise'])->whereNumber('submission')->name('revise');
            Route::post('/{submission}/tolak', [$controller, 'reject'])->whereNumber('submission')->name('reject');
        });
    }

    Route::middleware('role:dosen')->prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/', [DosenLetterController::class, 'index'])->name('index');
        Route::get('/{submission}', [DosenLetterController::class, 'show'])->whereNumber('submission')->name('show');
        Route::get('/{submission}/tanda-tangan', [DosenLetterController::class, 'signForm'])->whereNumber('submission')->name('sign');
        Route::post('/{submission}/tanda-tangan', [DosenLetterController::class, 'sign'])->whereNumber('submission')->name('sign.store');
        Route::post('/{submission}/revisi', [DosenLetterController::class, 'revise'])->whereNumber('submission')->name('revise');
        Route::post('/{submission}/tolak', [DosenLetterController::class, 'reject'])->whereNumber('submission')->name('reject');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminLetterController::class, 'index'])->name('index');
        Route::get('/pengajuan/{submission}', [AdminLetterController::class, 'show'])->whereNumber('submission')->name('show');

        Route::get('/jenis', [LetterTypeController::class, 'index'])->name('types.index');
        Route::get('/jenis/baru', [LetterTypeController::class, 'create'])->name('types.create');
        Route::post('/jenis', [LetterTypeController::class, 'store'])->name('types.store');
        Route::get('/jenis/{type}/ubah', [LetterTypeController::class, 'edit'])->name('types.edit');
        Route::put('/jenis/{type}', [LetterTypeController::class, 'update'])->name('types.update');
        Route::post('/jenis/{type}/aktif', [LetterTypeController::class, 'toggle'])->name('types.toggle');
        Route::get('/jenis/{type}/alur', [LetterTypeController::class, 'workflow'])->name('types.workflow');
        Route::put('/jenis/{type}/alur', [LetterTypeController::class, 'updateWorkflow'])->name('types.workflow.update');

        Route::get('/template', [LetterTemplateController::class, 'index'])->name('templates.index');
        Route::get('/template/baru', [LetterTemplateController::class, 'create'])->name('templates.create');
        Route::post('/template', [LetterTemplateController::class, 'store'])->name('templates.store');
        Route::get('/template/{template}/ubah', [LetterTemplateController::class, 'edit'])->name('templates.edit');
        Route::put('/template/{template}', [LetterTemplateController::class, 'update'])->name('templates.update');

        Route::get('/penandatangan', [SignatoryController::class, 'index'])->name('signatories.index');
        Route::post('/penandatangan', [SignatoryController::class, 'store'])->name('signatories.store');
        Route::put('/penandatangan/{signatory}', [SignatoryController::class, 'update'])->name('signatories.update');
        Route::post('/penandatangan/{signatory}/aktif', [SignatoryController::class, 'toggle'])->name('signatories.toggle');
    });
});
