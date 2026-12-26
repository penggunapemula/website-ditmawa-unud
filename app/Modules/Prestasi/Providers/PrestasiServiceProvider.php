<?php

namespace App\Modules\Prestasi\Providers;

use Illuminate\Support\ServiceProvider;

class PrestasiServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/web.php');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
