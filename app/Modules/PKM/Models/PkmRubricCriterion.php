<?php

namespace App\Modules\PKM\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PkmRubricCriterion extends Model
{
    protected $fillable = ['period_id', 'code', 'name', 'description', 'maximum_score', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['maximum_score' => 'decimal:2', 'is_active' => 'boolean'];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(PkmPeriod::class, 'period_id');
    }

    public function scores(): HasMany
    {
        return $this->hasMany(PkmReviewScore::class, 'criterion_id');
    }
}
