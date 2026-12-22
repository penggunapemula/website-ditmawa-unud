<?php

namespace App\Providers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

/** Konfigurasi lintas modul. Setiap modul mendaftarkan dirinya sendiri lewat Providers/ miliknya. */
class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Waktu relatif (diffForHumans) dan nama bulan berbahasa Indonesia.
        Carbon::setLocale('id');

        Relation::morphMap(['user' => User::class]);
    }
}
