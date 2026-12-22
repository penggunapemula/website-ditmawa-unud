<?php

namespace App\Modules\Prestasi\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AchievementDocument extends Model
{
    protected $fillable = ['achievement_id', 'type', 'original_name', 'file_path', 'mime_type', 'file_size', 'uploaded_by'];

    public function achievement(): BelongsTo
    {
        return $this->belongsTo(Achievement::class);
    }
}
