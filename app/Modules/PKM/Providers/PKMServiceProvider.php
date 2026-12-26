<?php

namespace App\Modules\PKM\Providers;

use Illuminate\Support\ServiceProvider;

class PKMServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/web.php');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
