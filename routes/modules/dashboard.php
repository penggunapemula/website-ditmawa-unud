<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->middleware('role:admin')->name('dashboard.admin');
    Route::get('/dashboard/dosen', [DashboardController::class, 'dosen'])->middleware('role:dosen')->name('dashboard.dosen');
    Route::get('/dashboard/mahasiswa', [DashboardController::class, 'mahasiswa'])->middleware('role:mahasiswa')->name('dashboard.mahasiswa');
    Route::get('/dashboard/petugas-prodi', [DashboardController::class, 'petugasProdi'])->middleware('role:petugas_prodi')->name('dashboard.petugas_prodi');
    Route::get('/dashboard/petugas-dekanat', [DashboardController::class, 'petugasDekanat'])->middleware('role:petugas_dekanat')->name('dashboard.petugas_dekanat');
});
