<?php

namespace App\Modules\PKM\Models;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PkmPeriod extends Model
{
    protected $fillable = ['academic_year_id', 'name', 'open_at', 'close_at', 'is_active'];

    protected function casts(): array
    {
        return ['open_at' => 'datetime', 'close_at' => 'datetime', 'is_active' => 'boolean'];
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function rubricCriteria(): HasMany
    {
        return $this->hasMany(PkmRubricCriterion::class, 'period_id')->orderBy('sort_order');
    }

    public function isOpen(): bool
    {
        return $this->is_active && now()->between($this->open_at, $this->close_at);
    }

    public function scopeOpen(Builder $q): Builder
    {
        return $q->where('is_active', true)->where('open_at', '<=', now())->where('close_at', '>=', now());
    }
}
