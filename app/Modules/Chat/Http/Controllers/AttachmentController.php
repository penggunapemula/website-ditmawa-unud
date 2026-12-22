<?php

namespace App\Modules\Chat\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Chat\Models\MessageAttachment;
use App\Modules\Chat\Services\AttachmentService;

class AttachmentController extends Controller
{
    public function download(MessageAttachment $attachment, AttachmentService $service)
    {
        $this->authorize('view', $attachment->message->conversation);

        return $service->download($attachment);
    }
}
