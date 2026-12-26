<?php

namespace App\Modules\PKM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PkmTeam extends Model
{
    protected $fillable = ['period_id', 'scheme_id', 'leader_id', 'name', 'leader_name', 'leader_nim', 'faculty', 'member_names', 'supervisor_name'];

    public function period(): BelongsTo
    {
        return $this->belongsTo(PkmPeriod::class, 'period_id');
    }

    public function scheme(): BelongsTo
    {
        return $this->belongsTo(PkmScheme::class, 'scheme_id');
    }

    public function leader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(PkmTeamMember::class, 'team_id');
    }

    public function memberUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'pkm_team_members', 'team_id', 'user_id')->withPivot('role');
    }

    public function supervisors(): HasMany
    {
        return $this->hasMany(PkmSupervisor::class, 'team_id');
    }

    public function supervisorUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'pkm_supervisors', 'team_id', 'lecturer_id');
    }

    public function submission(): HasOne
    {
        return $this->hasOne(PkmSubmission::class, 'team_id');
    }

    public function scopeVisibleTo(Builder $q, User $user): Builder
    {
        return $q->whereHas('members', fn (Builder $m) => $m->where('user_id', $user->id));
    }

    public function hasMember(User $user): bool
    {
        return $this->members()->where('user_id', $user->id)->exists();
    }

    public function isSupervisedBy(User $user): bool
    {
        return $this->supervisors()->where('lecturer_id', $user->id)->exists();
    }
}
