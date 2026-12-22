<?php

namespace App\Modules\Prestasi\Listeners;

use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Enums\UserRole;
use App\Models\User;
use App\Modules\Prestasi\Events\AchievementStatusChanged;
use App\Modules\Prestasi\Notifications\AchievementStatusNotification;
use Illuminate\Support\Facades\Notification;

class SendAchievementStatusNotification
{
    public function handle(AchievementStatusChanged $event): void
    {
        $a = $event->achievement;

        $recipients = match ($event->to) {
            AchievementStatus::WaitingLecturer => collect([$a->supervisor]),
            AchievementStatus::WaitingAdmin => User::role(UserRole::Admin)->where('is_active', true)->get(),
            AchievementStatus::Draft => collect(),
            default => collect([$a->student])->merge($a->memberUsers),
        };

        $recipients = $recipients->filter()->reject(fn (User $u) => $u->id === $event->actor?->id)->unique('id');

        Notification::send($recipients, new AchievementStatusNotification($a, $event->to, $event->note));
    }
}
