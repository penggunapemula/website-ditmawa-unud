<?php

namespace App\Modules\PKM\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PkmReviewScore extends Model
{
    protected $fillable = ['review_id', 'criterion_id', 'score', 'comment'];

    protected function casts(): array
    {
        return ['score' => 'decimal:2'];
    }

    public function review(): BelongsTo
    {
        return $this->belongsTo(PkmReview::class, 'review_id');
    }

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(PkmRubricCriterion::class, 'criterion_id');
    }
}
