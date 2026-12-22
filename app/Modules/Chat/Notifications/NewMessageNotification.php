<?php

namespace App\Modules\Chat\Notifications;

use App\Modules\Chat\Models\Message;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewMessageNotification extends Notification
{
    public function __construct(public Message $message) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'module' => 'chat',
            'title' => 'Pesan baru dari '.$this->message->sender->name,
            'message' => Str::limit($this->message->body ?? '[Lampiran]', 80),
            'url' => route('chat.show', $this->message->conversation_id),
        ];
    }
}
