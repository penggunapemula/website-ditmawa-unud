<?php

namespace App\Modules\Prestasi\Notifications;

use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Modules\Prestasi\Models\Achievement;
use Illuminate\Notifications\Notification;

class AchievementStatusNotification extends Notification
{
    public function __construct(
        public Achievement $achievement,
        public AchievementStatus $status,
        public ?string $note = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $route = match ($notifiable->role->value) {
            'admin' => 'prestasi.admin.show',
            'dosen' => 'prestasi.dosen.show',
            default => 'prestasi.mahasiswa.show',
        };

        return [
            'module' => 'prestasi',
            'title' => 'Prestasi: '.$this->achievement->title,
            'message' => 'Status: '.$this->status->label().($this->note ? ' — '.$this->note : ''),
            'url' => route($route, $this->achievement),
        ];
    }
}
