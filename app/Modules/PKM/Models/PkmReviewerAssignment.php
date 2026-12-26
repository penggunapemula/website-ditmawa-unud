<?php

namespace App\Modules\PKM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PkmReviewerAssignment extends Model
{
    public const STATUS_PENDING_CONFLICT = 'pending_conflict';

    public const STATUS_ASSIGNED = 'assigned';

    public const STATUS_CONFLICTED = 'conflicted';

    public const STATUS_COMPLETED = 'completed';

    public const CONFLICT_UNDECLARED = 'undeclared';

    public const CONFLICT_NONE = 'none';

    public const CONFLICT_PRESENT = 'conflict';

    protected $fillable = [
        'submission_id',
        'reviewer_id',
        'assigned_by',
        'assignment_status',
        'conflict_status',
        'conflict_notes',
        'conflict_declared_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return ['conflict_declared_at' => 'datetime', 'is_active' => 'boolean'];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(PkmSubmission::class, 'submission_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function review(): HasOne
    {
        return $this->hasOne(PkmReview::class, 'assignment_id');
    }
}
