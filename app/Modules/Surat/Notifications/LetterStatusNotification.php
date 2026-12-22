<?php

namespace App\Modules\Surat\Notifications;

use App\Modules\Surat\Models\LetterSubmission;
use Illuminate\Notifications\Notification;

class LetterStatusNotification extends Notification
{
    public function __construct(
        public LetterSubmission $submission,
        public string $title,
        public string $message,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $route = match ($notifiable->role->value) {
            'admin' => 'surat.admin.show',
            'dosen' => 'surat.dosen.show',
            'petugas_prodi' => 'surat.prodi.show',
            'petugas_dekanat' => 'surat.dekanat.show',
            default => 'surat.mahasiswa.show',
        };

        return [
            'module' => 'surat',
            'title' => $this->title,
            'message' => $this->message,
            'url' => route($route, $this->submission),
        ];
    }
}
