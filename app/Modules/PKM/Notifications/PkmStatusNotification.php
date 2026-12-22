<?php

namespace App\Modules\PKM\Notifications;

use App\Modules\PKM\Enums\PkmStatus;
use App\Modules\PKM\Models\PkmSubmission;
use Illuminate\Notifications\Notification;

class PkmStatusNotification extends Notification
{
    public function __construct(
        public PkmSubmission $submission,
        public PkmStatus $status,
        public ?string $note = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $route = match ($notifiable->role->value) {
            'admin' => 'pkm.admin.show',
            'dosen' => 'pkm.dosen.show',
            default => 'pkm.mahasiswa.submission.show',
        };

        return [
            'module' => 'pkm',
            'title' => 'PKM: '.$this->submission->title,
            'message' => 'Status: '.$this->status->label().($this->note ? ' — '.$this->note : ''),
            'url' => route($route, $this->submission),
        ];
    }
}
