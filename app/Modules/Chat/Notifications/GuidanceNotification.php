<?php

namespace App\Modules\Chat\Notifications;

use App\Modules\Chat\Models\GuidanceSession;
use Illuminate\Notifications\Notification;

class GuidanceNotification extends Notification
{
    public function __construct(public GuidanceSession $session, public string $title, public string $message) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return ['module' => 'bimbingan', 'title' => $this->title, 'message' => $this->message, 'url' => route('guidance.index')];
    }
}
