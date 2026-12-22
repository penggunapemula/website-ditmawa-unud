<?php

namespace App\Modules\PKM\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PkmDocument extends Model
{
    protected $fillable = ['submission_id', 'type', 'original_name', 'file_path', 'mime_type', 'file_size', 'uploaded_by'];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(PkmSubmission::class, 'submission_id');
    }
}
