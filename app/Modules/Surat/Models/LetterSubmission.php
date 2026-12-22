<?php

namespace App\Modules\Surat\Models;

use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Models\User;
use App\Modules\Surat\Enums\LetterStatus;
use App\Modules\Surat\Enums\StepActor;
use Database\Factories\LetterSubmissionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LetterSubmission extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => LetterStatus::class,
            'submission_date' => 'date',
            'form_data' => 'array',
            'student_snapshot' => 'array',
            'submitted_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    protected static function newFactory(): LetterSubmissionFactory
    {
        return LetterSubmissionFactory::new();
    }

    public function letterType(): BelongsTo
    {
        return $this->belongsTo(LetterType::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(LetterDocument::class)->where('kind', '!=', 'final');
    }

    public function finalDocuments(): HasMany
    {
        return $this->hasMany(LetterDocument::class)->where('kind', 'final');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(LetterApproval::class)->orderBy('id');
    }

    public function signatures(): HasMany
    {
        return $this->hasMany(LetterSignature::class)->orderBy('step_order');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(LetterStatusHistory::class)->orderByDesc('id');
    }

    public function verificationTokens(): HasMany
    {
        return $this->hasMany(DocumentVerificationToken::class);
    }

    /** Tahap yang sedang berjalan (null bila sudah final / menunggu revisi). */
    public function currentStep(): ?LetterWorkflow
    {
        if ($this->status !== LetterStatus::InProcess || $this->current_step_order === null) {
            return null;
        }

        return $this->letterType->workflows->firstWhere('step_order', $this->current_step_order);
    }

    public function currentActor(): ?StepActor
    {
        return $this->currentStep()?->actor;
    }

    /** Nilai isian tambahan siap tampil (tanggal diformat Indonesia). */
    public function formValue(array $field): string
    {
        $value = $this->form_data[$field['key']] ?? null;
        if ($value === null || $value === '') {
            return '';
        }
        if (($field['type'] ?? 'text') === 'date') {
            try {
                return \Carbon\Carbon::parse($value)->locale('id')->translatedFormat('j F Y');
            } catch (\Throwable) {
                return (string) $value;
            }
        }

        return is_array($value) ? implode(', ', $value) : (string) $value;
    }

    public function isOwnedBy(User $user): bool
    {
        return $this->student_id === $user->id;
    }

    /** Kalimat status ringkas untuk mahasiswa. */
    public function statusMessage(): string
    {
        return match ($this->status) {
            LetterStatus::InProcess => $this->currentActor()?->waitingMessage() ?? 'Sedang diproses',
            LetterStatus::Revision => 'Perlu revisi — periksa catatan petugas',
            LetterStatus::Rejected => 'Pengajuan ditolak',
            LetterStatus::Completed => 'Surat selesai dan siap diunduh',
            LetterStatus::Cancelled => 'Pengajuan dibatalkan',
        };
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! filled($term)) {
            return $query;
        }
        $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $term).'%';

        return $query->where(fn (Builder $q) => $q
            ->where('registration_number', 'like', $like)
            ->orWhere('letter_number', 'like', $like)
            ->orWhere('purpose', 'like', $like)
            ->orWhereHas('student', fn (Builder $s) => $s->where('name', 'like', $like)
                ->orWhereHas('studentProfile', fn (Builder $p) => $p->where('nim', 'like', $like))));
    }

    /** Surat yang tahap berjalannya dikerjakan salah satu pelaku tertentu. @param array<int,string> $actors */
    public function scopeAtActor(Builder $query, array $actors): Builder
    {
        return $query->where('status', LetterStatus::InProcess->value)
            ->whereExists(fn ($sub) => $sub->selectRaw('1')->from('letter_workflows as lw')
                ->whereColumn('lw.letter_type_id', 'letter_submissions.letter_type_id')
                ->whereColumn('lw.step_order', 'letter_submissions.current_step_order')
                ->whereIn('lw.actor', $actors));
    }

    /** Surat yang sedang menunggu tanda tangan dosen tertentu (sesuai penugasan, tahap, wilayah, jenis surat). */
    public function scopeAwaitingSignatureOf(Builder $query, User $user): Builder
    {
        return $query->where(function (Builder $q) use ($user) {
            $q->whereRaw('1 = 0');
            foreach (SignatoryAssignment::effective()->where('user_id', $user->id)->get() as $a) {
                $q->orWhere(function (Builder $w) use ($a) {
                    $w->atActor([$a->actor->value]);
                    $a->actor->isProdi()
                        ? $w->where('study_program_id', $a->study_program_id)
                        : $w->where('faculty_id', $a->faculty_id);
                    if ($a->letter_type_id) {
                        $w->where('letter_type_id', $a->letter_type_id);
                    }
                });
            }
        });
    }

    /** Surat yang boleh dilihat/dikelola pengguna (pembatasan prodi/fakultas/pemilik). */
    public function scopeAccessibleTo(Builder $query, User $user): Builder
    {
        return match ($user->role) {
            \App\Enums\UserRole::Admin => $query,
            \App\Enums\UserRole::Mahasiswa => $query->where('student_id', $user->id),
            \App\Enums\UserRole::PetugasProdi => $query->where('study_program_id', $user->staffProfile?->study_program_id ?? 0),
            \App\Enums\UserRole::PetugasDekanat => $query->where('faculty_id', $user->staffProfile?->faculty_id ?? 0),
            \App\Enums\UserRole::Dosen => $query->where(function (Builder $q) use ($user) {
                // Dosen hanya melihat surat dalam cakupan penugasan penandatangan aktifnya.
                $assignments = SignatoryAssignment::effective()->where('user_id', $user->id)->get();
                $q->whereRaw('1 = 0');
                foreach ($assignments as $a) {
                    $q->orWhere(function (Builder $w) use ($a) {
                        $a->actor->isProdi()
                            ? $w->where('study_program_id', $a->study_program_id)
                            : $w->where('faculty_id', $a->faculty_id);
                        if ($a->letter_type_id) {
                            $w->where('letter_type_id', $a->letter_type_id);
                        }
                    });
                }
            }),
        };
    }
}
