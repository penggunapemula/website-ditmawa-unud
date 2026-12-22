<?php

namespace App\Modules\PKM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PkmMonitoringAssignment extends Model
{
    protected $fillable = ['submission_id', 'mentor_id', 'assigned_by', 'is_active', 'assigned_at'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'assigned_at' => 'datetime'];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(PkmSubmission::class, 'submission_id');
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function entries(): HasMany
    {
        return $this->hasMany(PkmMonitoringEntry::class, 'assignment_id');
    }
}
