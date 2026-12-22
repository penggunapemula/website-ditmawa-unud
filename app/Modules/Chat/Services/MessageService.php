<?php

namespace App\Modules\Chat\Services;

use App\Models\User;
use App\Modules\Chat\Events\MessageSent;
use App\Modules\Chat\Models\Conversation;
use App\Modules\Chat\Models\Message;
use App\Modules\Chat\Notifications\NewMessageNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class MessageService
{
    public function __construct(private AttachmentService $attachments) {}

    /** @param  \Illuminate\Http\UploadedFile[]  $uploads */
    public function send(Conversation $conversation, User $sender, ?string $body, array $uploads = []): Message
    {
        if (! $conversation->isActive()) {
            throw ValidationException::withMessages(['body' => 'Percakapan sudah selesai, pesan baru tidak dapat dikirim.']);
        }

        $message = DB::transaction(function () use ($conversation, $sender, $body, $uploads) {
            $message = $conversation->messages()->create([
                'sender_id' => $sender->id, 'body' => $body, 'sent_at' => now(),
            ]);
            $this->attachments->attach($message, $uploads);
            $conversation->participants()->where('user_id', $sender->id)->update(['last_read_at' => now()]);
            $conversation->touch();

            return $message;
        });

        $message->load(['sender', 'attachments']);

        Notification::send(
            $conversation->users()->where('users.id', '!=', $sender->id)->get(),
            new NewMessageNotification($message),
        );
        MessageSent::dispatch($message);

        return $message;
    }
}
