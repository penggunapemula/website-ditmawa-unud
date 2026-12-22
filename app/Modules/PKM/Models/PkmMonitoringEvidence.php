<?php

namespace App\Modules\PKM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PkmMonitoringEvidence extends Model
{
    protected $fillable = ['entry_id', 'uploaded_by', 'original_name', 'file_path', 'mime_type', 'file_size'];

    public function entry(): BelongsTo
    {
        return $this->belongsTo(PkmMonitoringEntry::class, 'entry_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
