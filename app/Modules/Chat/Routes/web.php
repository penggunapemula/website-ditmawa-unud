<?php

use App\Modules\Chat\Http\Controllers\AttachmentController;
use App\Modules\Chat\Http\Controllers\ConversationController;
use App\Modules\Chat\Http\Controllers\GuidanceController;
use App\Modules\Chat\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('chat')->name('chat.')->group(function () {
    Route::get('/', [ConversationController::class, 'index'])->name('index');
    Route::get('/baru', [ConversationController::class, 'create'])->name('create');
    Route::post('/', [ConversationController::class, 'store'])->name('store');
    Route::get('/lampiran/{attachment}', [AttachmentController::class, 'download'])->name('attachment.download');
    Route::get('/{conversation}', [ConversationController::class, 'show'])->name('show');
    Route::patch('/{conversation}/selesai', [ConversationController::class, 'complete'])->name('complete');
    Route::get('/{conversation}/pesan', [MessageController::class, 'index'])->name('message.index');
    Route::post('/{conversation}/pesan', [MessageController::class, 'store'])->name('message.store');
});

// Jadwal & logbook bimbingan: mahasiswa ↔ dosen pembimbing.
Route::middleware('auth')->prefix('bimbingan')->name('guidance.')->group(function () {
    Route::get('/', [GuidanceController::class, 'index'])->middleware('role:mahasiswa,dosen')->name('index');
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/ajukan', [GuidanceController::class, 'create'])->name('create');
        Route::post('/', [GuidanceController::class, 'store'])->name('store');
    });
    Route::middleware('role:dosen')->group(function () {
        Route::post('/{session}/terima', [GuidanceController::class, 'accept'])->whereNumber('session')->name('accept');
        Route::post('/{session}/tolak', [GuidanceController::class, 'reject'])->whereNumber('session')->name('reject');
        Route::post('/{session}/selesai', [GuidanceController::class, 'complete'])->whereNumber('session')->name('complete');
    });
    Route::post('/{session}/batal', [GuidanceController::class, 'cancel'])->whereNumber('session')->middleware('role:mahasiswa,dosen')->name('cancel');
});
