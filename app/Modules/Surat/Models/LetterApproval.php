<?php

namespace App\Modules\Surat\Models;

use App\Models\User;
use App\Modules\Surat\Enums\ApprovalDecision;
use App\Modules\Surat\Enums\StepActor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LetterApproval extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'decision' => ApprovalDecision::class,
            'step_actor' => StepActor::class,
            'acted_at' => 'datetime',
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(LetterSubmission::class, 'letter_submission_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
