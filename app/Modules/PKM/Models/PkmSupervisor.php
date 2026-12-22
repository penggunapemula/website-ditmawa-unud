<?php

namespace App\Modules\PKM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PkmSupervisor extends Model
{
    protected $fillable = ['team_id', 'lecturer_id', 'role'];

    public function team(): BelongsTo
    {
        return $this->belongsTo(PkmTeam::class, 'team_id');
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }
}
