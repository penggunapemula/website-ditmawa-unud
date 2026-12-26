<?php

namespace App\Providers;

use App\Models\User;
use App\Support\Settings;
use Carbon\Carbon;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Settings::class);
    }

    public function boot(): void
    {
        Carbon::setLocale('id');
        // Modul bimbingan sudah dihapus; skema tabelnya dipertahankan agar data lama aman.
        $this->loadMigrationsFrom(app_path('Modules/Chat/Database/Migrations'));
        Relation::morphMap(['user' => User::class]);
        ResetPassword::createUrlUsing(fn (User $user, string $token) => route('password.reset', ['token' => $token, 'email' => $user->email]));
        ResetPassword::toMailUsing(fn (User $user, string $token) => (new MailMessage)
            ->subject('Atur ulang kata sandi operator Ditmawa')
            ->view('emails.reset-password', [
                'name' => $user->name,
                'url' => route('password.reset', ['token' => $token, 'email' => $user->email]),
                'minutes' => config('auth.passwords.users.expire'),
            ]));
        View::composer(['layouts.*', 'errors.*', 'public.*', 'auth.*'], fn ($view) => $view->with('site', app(Settings::class)));
    }
}
