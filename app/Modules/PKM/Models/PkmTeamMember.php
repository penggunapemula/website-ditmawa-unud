<?php

namespace App\Modules\PKM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PkmTeamMember extends Model
{
    protected $fillable = ['team_id', 'user_id', 'role'];

    public function team(): BelongsTo
    {
        return $this->belongsTo(PkmTeam::class, 'team_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
