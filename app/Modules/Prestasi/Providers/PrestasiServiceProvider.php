<?php

namespace App\Modules\Prestasi\Providers;

use App\Modules\Prestasi\Events\AchievementStatusChanged;
use App\Modules\Prestasi\Listeners\SendAchievementStatusNotification;
use App\Modules\Prestasi\Models\Achievement;
use App\Modules\Prestasi\Policies\AchievementPolicy;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/** Mendaftarkan view, route, migrasi, policy, dan event milik modul Prestasi. */
class PrestasiServiceProvider extends ServiceProvider
{
    private const BASE = __DIR__.'/..';

    public function boot(): void
    {
        $this->loadViewsFrom(self::BASE.'/Resources/views', 'prestasi');
        $this->loadMigrationsFrom(self::BASE.'/Database/Migrations');
        Route::middleware('web')->group(self::BASE.'/Routes/web.php');

        Relation::morphMap(['achievement' => Achievement::class]);
        Gate::policy(Achievement::class, AchievementPolicy::class);
        Event::listen(AchievementStatusChanged::class, SendAchievementStatusNotification::class);
    }
}
