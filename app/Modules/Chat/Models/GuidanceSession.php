<?php

namespace App\Modules\Chat\Models;

use App\Modules\Chat\Enums\GuidanceStatus;
use App\Models\User;
use App\Modules\PKM\Models\PkmTeam;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Satu sesi bimbingan antara mahasiswa dan dosen pembimbingnya (jadwal + logbook hasil). */
class GuidanceSession extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => GuidanceStatus::class,
            'proposed_at' => 'datetime',
            'scheduled_at' => 'datetime',
            'decided_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(PkmTeam::class, 'pkm_team_id');
    }

    /** Waktu pelaksanaan: jadwal final bila ada, selain itu usulan mahasiswa. */
    public function when(): \Carbon\CarbonInterface
    {
        return $this->scheduled_at ?? $this->proposed_at;
    }

    public function scopeInvolving(Builder $query, User $user): Builder
    {
        return $query->where(fn ($q) => $q->where('student_id', $user->id)->orWhere('lecturer_id', $user->id));
    }
}
