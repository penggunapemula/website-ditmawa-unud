<?php

namespace App\Modules\PKM\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PkmReview extends Model
{
    protected $fillable = ['assignment_id', 'recommendation', 'notes', 'total_score', 'submitted_at', 'locked_at'];

    protected function casts(): array
    {
        return [
            'total_score' => 'decimal:2',
            'submitted_at' => 'datetime',
            'locked_at' => 'datetime',
        ];
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(PkmReviewerAssignment::class, 'assignment_id');
    }

    public function scores(): HasMany
    {
        return $this->hasMany(PkmReviewScore::class, 'review_id');
    }
}
