<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\LiveChatController;
use App\Http\Controllers\Public\DirectoratePublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DirectoratePublicController::class, 'home'])->name('home');
Route::prefix('direktorat')->name('directorate.')->group(function () {
    Route::get('/tentang', [DirectoratePublicController::class, 'about'])->name('about');
    Route::get('/profil', fn () => redirect()->route('directorate.about'))->name('profile');
    Route::get('/struktur-organisasi', fn () => redirect()->to(route('directorate.about').'#organisasi'))->name('organization');
    Route::get('/visi-misi', [DirectoratePublicController::class, 'vision'])->name('vision');
});
// Sesi masuk operator
Route::middleware('guest')->group(function () {
    Route::get('/operator/masuk', fn () => response()->view('auth.operator-login')
        ->header('Cache-Control', 'no-store, private, max-age=0')
        ->header('Pragma', 'no-cache'))->name('operator.login');
    Route::post('/operator/masuk', [AuthController::class, 'login'])->name('operator.login.attempt');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/berita', [DirectoratePublicController::class, 'news'])->name('public.news.index');
Route::get('/berita/{news}', [DirectoratePublicController::class, 'newsShow'])->name('public.news.show');
Route::get('/pengumuman', [DirectoratePublicController::class, 'announcements'])->name('public.announcements');
Route::get('/pengumuman/{announcement}', [DirectoratePublicController::class, 'announcementShow'])->name('public.announcements.show');
Route::get('/agenda', [DirectoratePublicController::class, 'agenda'])->name('public.agenda');
Route::get('/layanan', [DirectoratePublicController::class, 'services'])->name('public.services');
Route::get('/layanan/ekspor/{format}', [DirectoratePublicController::class, 'programExport'])->whereIn('format', ['csv', 'pdf'])->name('public.programs.export');
Route::redirect('/ruang-mahasiswa', '/layanan');
Route::get('/sistem-informasi', [DirectoratePublicController::class, 'systems'])->name('public.systems');
Route::get('/galeri', [DirectoratePublicController::class, 'gallery'])->name('public.gallery');
Route::get('/dokumen', [DirectoratePublicController::class, 'documents'])->name('public.documents');
Route::get('/dokumen/{document}/unduh', [DirectoratePublicController::class, 'documentDownload'])->name('public.documents.download');
Route::get('/faq', [DirectoratePublicController::class, 'faq'])->name('public.faq');
Route::get('/kontak', [DirectoratePublicController::class, 'contact'])->name('public.contact');
Route::get('/pencarian', [DirectoratePublicController::class, 'search'])->name('public.search');

// Live chat (AI dan operator)
Route::controller(LiveChatController::class)->prefix('live-chat')->name('live-chat.')->group(function () {
    Route::get('/pesan', 'messages')->middleware('throttle:60,1,lc-poll')->name('messages');
    Route::post('/pesan', 'send')->middleware('throttle:10,1,lc-send')->name('send');
    Route::get('/operator', 'inbox')->middleware('auth')->name('inbox');
    Route::get('/operator/percakapan', 'operatorChats')->middleware('auth')->name('operator.chats');
    Route::get('/operator/{chat}/pesan', 'operatorMessages')->middleware('auth')->whereNumber('chat')->name('operator.messages');
    Route::post('/operator/{chat}', 'reply')->middleware('auth')->whereNumber('chat')->name('reply');
});

require __DIR__.'/modules/operator.php';
