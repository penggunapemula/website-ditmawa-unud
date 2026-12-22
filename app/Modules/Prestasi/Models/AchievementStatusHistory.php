<?php

namespace App\Modules\Prestasi\Models;

use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AchievementStatusHistory extends Model
{
    protected $fillable = ['achievement_id', 'from_status', 'to_status', 'changed_by', 'note'];

    protected function casts(): array
    {
        return ['from_status' => AchievementStatus::class, 'to_status' => AchievementStatus::class];
    }

    public function achievement(): BelongsTo
    {
        return $this->belongsTo(Achievement::class);
    }

    public function changer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
