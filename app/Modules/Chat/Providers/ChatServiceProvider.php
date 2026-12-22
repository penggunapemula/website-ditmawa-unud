<?php

namespace App\Modules\Chat\Providers;

use App\Modules\Chat\Models\Conversation;
use App\Modules\Chat\Models\GuidanceSession;
use App\Modules\Chat\Policies\ConversationPolicy;
use App\Modules\Chat\Policies\GuidanceSessionPolicy;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/** Mendaftarkan view, route, migrasi, dan policy milik modul Chat & Bimbingan. */
class ChatServiceProvider extends ServiceProvider
{
    private const BASE = __DIR__.'/..';

    public function boot(): void
    {
        $this->loadViewsFrom(self::BASE.'/Resources/views', 'chat');
        $this->loadMigrationsFrom(self::BASE.'/Database/Migrations');
        Route::model('session', GuidanceSession::class);
        Route::middleware('web')->group(self::BASE.'/Routes/web.php');

        Relation::morphMap(['guidance_session' => GuidanceSession::class]);
        Gate::policy(Conversation::class, ConversationPolicy::class);
        Gate::policy(GuidanceSession::class, GuidanceSessionPolicy::class);
    }
}
