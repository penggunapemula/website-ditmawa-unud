<?php

namespace App\Modules\PKM\Models;

use App\Enums\ReviewDecision;
use App\Enums\ReviewStage;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PkmVerification extends Model
{
    protected $fillable = ['submission_id', 'verifier_id', 'stage', 'decision', 'notes'];

    protected function casts(): array
    {
        return ['stage' => ReviewStage::class, 'decision' => ReviewDecision::class];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(PkmSubmission::class, 'submission_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifier_id');
    }
}
