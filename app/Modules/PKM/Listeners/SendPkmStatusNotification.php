<?php

namespace App\Modules\PKM\Listeners;

use App\Modules\PKM\Enums\PkmStatus;
use App\Enums\UserRole;
use App\Models\User;
use App\Modules\PKM\Events\PkmStatusChanged;
use App\Modules\PKM\Notifications\PkmStatusNotification;
use Illuminate\Support\Facades\Notification;

class SendPkmStatusNotification
{
    public function handle(PkmStatusChanged $event): void
    {
        $team = $event->submission->team;

        $recipients = match ($event->to) {
            PkmStatus::WaitingLecturer => $team->supervisorUsers,
            PkmStatus::WaitingAdmin => User::role(UserRole::Admin)->where('is_active', true)->get(),
            PkmStatus::Draft => collect(),
            default => $team->memberUsers,
        };

        $recipients = $recipients->reject(fn (User $u) => $u->id === $event->actor?->id)->unique('id');

        Notification::send($recipients, new PkmStatusNotification($event->submission, $event->to, $event->note));
    }
}
