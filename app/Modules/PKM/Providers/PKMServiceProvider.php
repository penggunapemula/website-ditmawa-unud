<?php

namespace App\Modules\PKM\Providers;

use App\Modules\PKM\Events\PkmStatusChanged;
use App\Modules\PKM\Listeners\SendPkmStatusNotification;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Models\PkmTeam;
use App\Modules\PKM\Policies\PkmSubmissionPolicy;
use App\Modules\PKM\Policies\PkmTeamPolicy;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/** Mendaftarkan view, route, migrasi, policy, dan event milik modul PKM. */
class PKMServiceProvider extends ServiceProvider
{
    private const BASE = __DIR__.'/..';

    public function boot(): void
    {
        $this->loadViewsFrom(self::BASE.'/Resources/views', 'pkm');
        $this->loadMigrationsFrom(self::BASE.'/Database/Migrations');
        Route::middleware('web')->group(self::BASE.'/Routes/web.php');

        Relation::morphMap(['pkm_submission' => PkmSubmission::class]);
        Gate::policy(PkmTeam::class, PkmTeamPolicy::class);
        Gate::policy(PkmSubmission::class, PkmSubmissionPolicy::class);
        Event::listen(PkmStatusChanged::class, SendPkmStatusNotification::class);
    }
}
