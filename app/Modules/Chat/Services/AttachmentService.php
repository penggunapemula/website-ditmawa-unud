<?php

namespace App\Modules\Chat\Services;

use App\Modules\Chat\Models\Message;
use App\Modules\Chat\Models\MessageAttachment;
use App\Support\PrivateFileStorage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentService
{
    public function __construct(private PrivateFileStorage $files) {}

    /** @param  \Illuminate\Http\UploadedFile[]  $uploads */
    public function attach(Message $message, array $uploads): void
    {
        foreach ($uploads as $file) {
            $message->attachments()->create($this->files->store($file, "chat/{$message->conversation_id}"));
        }
    }

    public function download(MessageAttachment $attachment): StreamedResponse
    {
        return $this->files->download($attachment->file_path, $attachment->original_name);
    }
}
