<?php

namespace App\Modules\Prestasi\Models;

use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Models\AcademicYear;
use App\Models\User;
use Database\Factories\AchievementFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Achievement extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => AchievementStatus::class,
            'event_date' => 'date',
            'published_at' => 'datetime',
            'is_group' => 'boolean',
        ];
    }

    protected static function newFactory(): AchievementFactory
    {
        return AchievementFactory::new();
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AchievementCategory::class, 'category_id');
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(AchievementLevel::class, 'level_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(AchievementMember::class);
    }

    public function memberUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'achievement_members')->withPivot('role');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(AchievementDocument::class);
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(AchievementVerification::class)->latest('id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(AchievementStatusHistory::class)->latest('id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', AchievementStatus::Approved->value)->whereNotNull('published_at');
    }

    /** Prestasi milik/diikuti mahasiswa tertentu. */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $query->where(fn (Builder $q) => $q
            ->where('student_id', $user->id)
            ->orWhereHas('members', fn (Builder $m) => $m->where('user_id', $user->id)));
    }

    public function involves(User $user): bool
    {
        return $this->student_id === $user->id
            || $this->members()->where('user_id', $user->id)->exists();
    }
}
