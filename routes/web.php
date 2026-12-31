<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\LiveChatController;
use App\Http\Controllers\Operator\BackupController;
use App\Http\Controllers\Operator\DashboardController;
use App\Http\Controllers\Operator\ImportController;
use App\Http\Controllers\Operator\ReportController;
use App\Http\Controllers\Operator\ResourceController;
use App\Http\Controllers\Operator\SettingsController;
use App\Http\Controllers\Operator\ToolsController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/public.php';

Route::post('live-chat/pesan', [LiveChatController::class, 'send'])->middleware('throttle:20,1')->name('live-chat.send');
Route::get('live-chat/pesan', [LiveChatController::class, 'messages'])->middleware('throttle:90,1,chat-poll')->name('live-chat.messages');
Route::post('live-chat/nilai', [LiveChatController::class, 'rate'])->middleware('throttle:30,1,chat-rate')->name('live-chat.rate');

Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('operator/masuk', 'show')->name('operator.login');
    Route::post('operator/masuk', 'login')->name('operator.login.attempt');
    Route::get('operator/lupa-sandi', 'forgot')->name('password.request');
    Route::post('operator/lupa-sandi', 'sendLink')->middleware('throttle:5,10')->name('password.email');
    Route::get('operator/atur-ulang/{token}', 'reset')->name('password.reset');
    Route::post('operator/atur-ulang', 'updatePassword')->middleware('throttle:5,10')->name('password.update');
});

Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'operator', 'idle'])->group(function () {
    Route::get('live-chat/operator', [LiveChatController::class, 'inbox'])->name('live-chat.inbox');
    Route::get('live-chat/operator/percakapan', [LiveChatController::class, 'operatorChats'])->name('live-chat.operator.chats');
    Route::get('live-chat/operator/{chat}/pesan', [LiveChatController::class, 'operatorMessages'])->whereNumber('chat')->name('live-chat.operator.messages');
    Route::post('live-chat/operator/{chat}', [LiveChatController::class, 'reply'])->whereNumber('chat')->name('live-chat.reply');
    Route::post('live-chat/operator/{chat}/status', [LiveChatController::class, 'status'])->whereNumber('chat')->name('live-chat.status');
    Route::post('live-chat/operator/template', [LiveChatController::class, 'saveTemplate'])->name('live-chat.template.store');
    Route::put('live-chat/operator/template/{template}', [LiveChatController::class, 'saveTemplate'])->whereNumber('template')->name('live-chat.template.update');
    Route::delete('live-chat/operator/template/{template}', [LiveChatController::class, 'deleteTemplate'])->whereNumber('template')->name('live-chat.template.destroy');

    // Berita dan pengumuman mempertahankan nama rute lama.
    foreach ([
        ['operator/berita', 'operator.news', 'berita', 'news', 'tambah', 'ubah'],
        ['admin/pengumuman', 'admin.announcements', 'pengumuman', 'announcement', 'create', 'edit'],
    ] as [$uri, $name, $resource, $param, $create, $edit]) {
        Route::controller(ResourceController::class)->prefix($uri)->name("$name.")->group(function () use ($resource, $param, $create, $edit) {
            Route::get('/', 'index')->name('index')->defaults('resource', $resource);
            Route::get($create, 'create')->name('create')->defaults('resource', $resource);
            Route::post('/', 'store')->name('store')->defaults('resource', $resource);
            Route::get("{{$param}}/$edit", 'edit')->name('edit')->whereNumber($param)->defaults('resource', $resource);
            Route::put("{{$param}}", 'update')->name('update')->whereNumber($param)->defaults('resource', $resource);
            Route::delete("{{$param}}", 'destroy')->name('destroy')->whereNumber($param)->defaults('resource', $resource);
        });
    }

    Route::prefix('operator')->name('operator.')->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');

        Route::controller(ResourceController::class)->group(function () {
            Route::get('jadwal', 'index')->name('schedule.index')->defaults('resource', 'jadwal');
            Route::post('jadwal', 'store')->name('schedule.store')->defaults('resource', 'jadwal');
            Route::put('jadwal/{competition}', 'update')->name('schedule.update')->defaults('resource', 'jadwal');
            Route::delete('jadwal/{competition}', 'destroy')->name('schedule.destroy')->defaults('resource', 'jadwal');

            Route::post('konten/{section}/massal', 'bulk')->name('content.bulk');
            Route::get('cms/{section}', 'index')->name('cms.section');
            Route::get('cms/{section}/tambah', 'create')->name('cms.create');
            Route::post('cms/{section}', 'store')->name('cms.store');
            Route::post('cms/{section}/urutan', 'reorder')->name('cms.reorder');
            Route::post('cms/{section}/susun', 'arrange')->name('cms.arrange');
            Route::match(['post', 'put'], 'cms/{section}/pratinjau', 'preview')->name('cms.preview');
            Route::get('cms/{section}/{id}/ubah', 'edit')->name('cms.edit')->whereNumber('id');
            Route::post('cms/{section}/{id}/gandakan', 'duplicate')->name('cms.duplicate')->whereNumber('id');
            Route::put('cms/{section}/{id}', 'update')->name('cms.update')->whereNumber('id');
            Route::delete('cms/{section}/{id}', 'destroy')->name('cms.destroy')->whereNumber('id');
        });

        Route::controller(ImportController::class)->prefix('impor/{section}')->name('import.')->group(function () {
            Route::get('/', 'form')->name('form');
            Route::get('templat', 'template')->name('template');
            Route::post('pratinjau', 'preview')->name('preview');
            Route::post('/', 'store')->name('store');
        });

        Route::get('pengaturan', [SettingsController::class, 'edit'])->name('settings')->defaults('group', 'site');
        Route::get('profil-direktorat', [SettingsController::class, 'edit'])->name('profile-direktorat')->defaults('group', 'profile');
        Route::put('pengaturan', [SettingsController::class, 'update'])->name('settings.update');

        Route::get('laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('laporan/pdf', [ReportController::class, 'export'])->name('reports.export');

        Route::controller(ToolsController::class)->group(function () {
            Route::get('dokumen/{document}/berkas', 'document')->name('documents.file');
            Route::get('media', 'media')->name('media.index');
            Route::post('media', 'mediaStore')->name('media.store');
            Route::delete('media/{media}', 'mediaDestroy')->name('media.destroy');
            Route::get('log', 'logs')->name('logs');
            Route::get('sampah', 'trash')->name('trash.index');
            Route::post('sampah/{section}/{id}', 'restore')->name('trash.restore')->whereNumber('id');
            Route::get('aspirasi', 'aspirations')->name('aspirations.index');
            Route::get('aspirasi/{aspiration}', 'aspiration')->name('aspirations.show');
            Route::put('aspirasi/{aspiration}', 'aspirationUpdate')->name('aspirations.update');
            Route::get('aspirasi/{aspiration}/lampiran', 'attachment')->name('aspirations.attachment');
            Route::get('profil', 'account')->name('account');
            Route::put('profil', 'accountUpdate')->name('account.update');
            Route::post('tautan/{link}/uji', 'testLink')->name('links.test');
        });

        Route::get('cadangan', [BackupController::class, 'index'])->name('backup.index');
        Route::post('cadangan', [BackupController::class, 'download'])->name('backup.download');
    });
});
