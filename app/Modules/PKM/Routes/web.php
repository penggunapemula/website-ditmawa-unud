<?php

use App\Http\Controllers\Operator\ResourceController;
use App\Modules\PKM\Http\Controllers\PkmAdminController;
use App\Modules\PKM\Http\Controllers\PublicPkmController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::get('pkm-publik', [PublicPkmController::class, 'index'])->name('pkm.public.index');

    Route::middleware(['auth', 'operator', 'idle'])->group(function () {
        Route::prefix('pkm/admin')->name('pkm.admin.')->group(function () {
            foreach (['skema' => ['scheme', 'pkm-skema'], 'periode' => ['period', 'pkm-periode']] as $uri => [$name, $resource]) {
                Route::get($uri, [ResourceController::class, 'index'])->name("$name.index")->defaults('resource', $resource);
                Route::post($uri, [ResourceController::class, 'store'])->name("$name.store")->defaults('resource', $resource);
                Route::delete("$uri/{id}", [ResourceController::class, 'destroy'])->name("$name.destroy")->defaults('resource', $resource);
            }
            Route::controller(PkmAdminController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('tambah', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('{submission}', 'show')->name('show')->whereNumber('submission');
                Route::get('{submission}/ubah', 'edit')->name('edit')->whereNumber('submission');
                Route::put('{submission}', 'update')->name('update')->whereNumber('submission');
                Route::post('{submission}/tahapan', 'status')->name('status')->whereNumber('submission');
            });
        });
        Route::get('pkm/monitoring', [PkmAdminController::class, 'monitoring'])->name('pkm.monitoring.index');
        Route::post('pkm/monitoring/{submission}', [PkmAdminController::class, 'monitoringStore'])->name('pkm.monitoring.entries.store');
    });
});
