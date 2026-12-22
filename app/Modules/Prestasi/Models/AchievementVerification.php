<?php

namespace App\Modules\Prestasi\Models;

use App\Enums\ReviewDecision;
use App\Enums\ReviewStage;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AchievementVerification extends Model
{
    protected $fillable = ['achievement_id', 'verifier_id', 'stage', 'decision', 'notes'];

    protected function casts(): array
    {
        return ['stage' => ReviewStage::class, 'decision' => ReviewDecision::class];
    }

    public function achievement(): BelongsTo
    {
        return $this->belongsTo(Achievement::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifier_id');
    }
}
