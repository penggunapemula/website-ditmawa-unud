<?php

namespace App\Modules\Chat\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageAttachment extends Model
{
    protected $fillable = ['message_id', 'original_name', 'file_path', 'mime_type', 'file_size'];

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }
}
