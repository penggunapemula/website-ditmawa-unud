<?php

namespace App\Providers;

use App\Models\User;
use App\Modules\Chat\Models\Conversation;
use App\Modules\Chat\Policies\ConversationPolicy;
use App\Modules\PKM\Events\PkmStatusChanged;
use App\Modules\PKM\Listeners\SendPkmStatusNotification;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Models\PkmTeam;
use App\Modules\PKM\Policies\PkmSubmissionPolicy;
use App\Modules\PKM\Policies\PkmTeamPolicy;
use App\Modules\Prestasi\Events\AchievementStatusChanged;
use App\Modules\Prestasi\Listeners\SendAchievementStatusNotification;
use App\Modules\Prestasi\Models\Achievement;
use App\Modules\Prestasi\Policies\AchievementPolicy;
use App\Modules\Chat\Models\GuidanceSession;
use App\Modules\Chat\Policies\GuidanceSessionPolicy;
use App\Modules\Surat\Events\LetterStatusChanged;
use App\Modules\Surat\Listeners\SendLetterStatusNotification;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Policies\LetterSubmissionPolicy;
use App\Modules\Surat\Services\Signing\InternalSignatureProvider;
use App\Modules\Surat\Services\Signing\PsreSignatureProvider;
use App\Modules\Surat\Services\Signing\SignatureProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

/** Mendaftarkan policy, event listener, dan morph map semua modul di satu tempat. */
class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Penyedia tanda tangan dipilih lewat config/surat.php (internal | psre).
        $this->app->bind(SignatureProvider::class, fn ($app) => match (config('surat.signature_provider')) {
            'psre' => $app->make(PsreSignatureProvider::class),
            default => $app->make(InternalSignatureProvider::class),
        });
    }

    public function boot(): void
    {
        // Waktu relatif (diffForHumans) dan nama bulan berbahasa Indonesia.
        \Carbon\Carbon::setLocale('id');

        // Dipakai konteks percakapan (conversations.context_type) & notifikasi.
        Relation::morphMap([
            'user' => User::class,
            'achievement' => Achievement::class,
            'pkm_submission' => PkmSubmission::class,
            'letter_submission' => LetterSubmission::class,
            'guidance_session' => GuidanceSession::class,
        ]);

        Gate::policy(Achievement::class, AchievementPolicy::class);
        Gate::policy(PkmTeam::class, PkmTeamPolicy::class);
        Gate::policy(PkmSubmission::class, PkmSubmissionPolicy::class);
        Gate::policy(Conversation::class, ConversationPolicy::class);
        Gate::policy(LetterSubmission::class, LetterSubmissionPolicy::class);
        Gate::policy(GuidanceSession::class, GuidanceSessionPolicy::class);
        \Illuminate\Support\Facades\Route::model('session', GuidanceSession::class);

        Event::listen(AchievementStatusChanged::class, SendAchievementStatusNotification::class);
        Event::listen(PkmStatusChanged::class, SendPkmStatusNotification::class);
        Event::listen(LetterStatusChanged::class, SendLetterStatusNotification::class);
    }
}
