<?php

namespace App\Modules\PKM\Models;

use App\Modules\PKM\Enums\PkmStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PkmStatusHistory extends Model
{
    protected $fillable = ['submission_id', 'from_status', 'to_status', 'changed_by', 'note'];

    protected function casts(): array
    {
        return ['from_status' => PkmStatus::class, 'to_status' => PkmStatus::class];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(PkmSubmission::class, 'submission_id');
    }

    public function changer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
