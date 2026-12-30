<?php

use App\Http\Controllers\Public\ContentController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\StatisticsController;
use App\Http\Controllers\Public\VisitorController;
use Illuminate\Support\Facades\Route;

Route::controller(ContentController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::redirect('ruang-mahasiswa', '/');
    Route::redirect('direktorat/tentang', '/direktorat/profil', 301)->name('directorate.about');
    Route::redirect('direktorat/visi-misi', '/direktorat/profil#visi-misi', 301)->name('directorate.vision');
    Route::get('direktorat/profil', 'profile')->name('directorate.profile');
    Route::get('direktorat/struktur-organisasi', 'organization')->name('directorate.organization');
    Route::get('berita', 'news')->name('public.news.index');
    Route::get('berita/{news:slug}', 'newsShow')->name('public.news.show');
    Route::get('pengumuman', 'announcements')->name('public.announcements');
    Route::get('pengumuman/{announcement:slug}', 'announcementShow')->name('public.announcements.show');
    Route::get('agenda', 'agenda')->name('public.agenda');
    Route::get('agenda/{agenda}/kalender.ics', 'agendaIcs')->name('public.agenda.ics');
    Route::get('kalender-tenggat', 'calendar')->name('public.calendar');
    Route::get('kalender-tenggat.ics', 'calendarIcs')->name('public.calendar.ics');
    Route::get('galeri', 'gallery')->name('public.gallery');
    Route::get('dokumen', 'documents')->name('public.documents');
    Route::get('dokumen/{document}/unduh', 'documentDownload')->name('public.documents.download');
    Route::get('faq', 'faq')->name('public.faq');
    Route::get('pencarian', 'search')->name('public.search');
    Route::get('pencarian/saran', 'suggest')->middleware('throttle:60,1')->name('public.search.suggest');
    Route::get('cerita', 'stories')->name('stories.index');
    Route::get('cerita/{slug}', 'story')->name('stories.show');
    Route::get('sitemap.xml', 'sitemap')->name('sitemap');
});

Route::controller(ServiceController::class)->group(function () {
    Route::get('layanan', 'index')->name('public.services');
    Route::get('layanan/ekspor/{format}', 'export')->whereIn('format', ['csv', 'pdf'])->name('public.programs.export');
    Route::get('beasiswa', 'scholarships')->name('scholarships.index');
    Route::get('beasiswa/{slug}', 'scholarship')->name('scholarships.show');
    Route::get('ormawa', 'organizations')->name('organizations.index');
    Route::get('ormawa/{slug}', 'organization')->name('organizations.show');
    Route::get('sistem-informasi', 'systems')->name('public.systems');
    Route::get('alur-pendaftaran', 'flow')->name('public.flow');
    Route::get('pencari-layanan', 'finder')->name('public.finder');
    Route::get('cek-berkas', 'checklist')->name('public.checklist');
    Route::get('konseling', 'counseling')->name('public.counseling');
    Route::get('panduan-mahasiswa-baru', 'guide')->name('public.guide');
});

Route::controller(StatisticsController::class)->group(function () {
    Route::get('statistik', 'index')->name('statistics');
    Route::get('statistik/pratinjau', 'preview')->name('statistics.preview');
    Route::get('statistik/pdf', 'pdf')->middleware('throttle:10,1')->name('statistics.pdf');
    Route::get('statistik/csv', 'csv')->name('statistics.csv');
});

Route::controller(VisitorController::class)->group(function () {
    Route::get('kontak', 'contact')->name('public.contact');
    Route::get('aspirasi', 'create')->name('aspirations.create');
    Route::post('aspirasi', 'store')->middleware('throttle:4,10')->name('aspirations.store');
    Route::get('aspirasi/lacak', 'track')->name('aspirations.track');
    Route::post('aspirasi/lacak', 'lookup')->middleware('throttle:8,1')->name('aspirations.lookup');
    Route::get('pengingat', 'saved')->name('public.saved');
    Route::get('kebijakan-privasi', 'privacy')->name('public.privacy');
    Route::get('luring', 'offline')->name('offline');
});
