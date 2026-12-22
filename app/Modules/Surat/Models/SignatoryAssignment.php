<?php

namespace App\Modules\Surat\Models;

use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Models\User;
use App\Modules\Surat\Enums\StepActor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Penugasan resmi penandatangan. Dosen TIDAK otomatis berwenang menandatangani;
 * kewenangan hanya berasal dari baris penugasan aktif ini (dikelola Admin).
 */
class SignatoryAssignment extends Model
{
    protected $fillable = [
        'user_id', 'actor', 'faculty_id', 'study_program_id', 'letter_type_id',
        'position_title', 'is_active', 'valid_from', 'valid_until', 'assigned_by',
    ];

    protected function casts(): array
    {
        return [
            'actor' => StepActor::class,
            'is_active' => 'boolean',
            'valid_from' => 'date',
            'valid_until' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function letterType(): BelongsTo
    {
        return $this->belongsTo(LetterType::class);
    }

    /** Penugasan yang berlaku hari ini. */
    public function scopeEffective(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('valid_from')->orWhere('valid_from', '<=', $today))
            ->where(fn ($q) => $q->whereNull('valid_until')->orWhere('valid_until', '>=', $today));
    }

    /** Penugasan yang cocok dengan tahap, wilayah, dan jenis surat sebuah pengajuan. */
    public function scopeCovering(Builder $query, LetterSubmission $submission, StepActor $actor): Builder
    {
        $query->effective()->where('actor', $actor->value)
            ->where(fn ($q) => $q->whereNull('letter_type_id')->orWhere('letter_type_id', $submission->letter_type_id));

        return $actor->isProdi()
            ? $query->where('study_program_id', $submission->study_program_id)
            : $query->where('faculty_id', $submission->faculty_id);
    }
}
