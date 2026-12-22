<?php

namespace App\Modules\Surat\Services;

use App\Enums\UserRole;
use App\Models\User;
use App\Modules\Surat\Enums\LetterStatus;
use App\Modules\Surat\Enums\StepActor;
use App\Modules\Surat\Models\LetterSubmission;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Antrean surat per pengguna: tab, pencarian, filter, dan hitungan untuk dashboard. */
class LetterQueueService
{
    public const TABS = [
        'tindakan' => 'Perlu Tindakan',
        'revisi' => 'Menunggu Revisi',
        'proses' => 'Di Tahap Lain',
        'selesai' => 'Selesai',
        'semua' => 'Semua',
    ];

    /** Tahap yang dikerjakan pengguna (untuk tab "perlu tindakan"). @return array<int,string> */
    public function actorsOf(User $user): array
    {
        return match ($user->role) {
            UserRole::PetugasProdi => [StepActor::ProdiReview->value],
            UserRole::PetugasDekanat => [StepActor::DekanatReview->value],
            default => [],
        };
    }

    public function base(User $user): Builder
    {
        return LetterSubmission::accessibleTo($user)->with(['letterType', 'student.studentProfile', 'studyProgram']);
    }

    /** @param array<string,mixed> $filters tab, q, type, status */
    public function paginate(User $user, array $filters, int $perPage = 12): LengthAwarePaginator
    {
        return $this->filtered($user, $filters)->latest('letter_submissions.updated_at')->paginate($perPage)->withQueryString();
    }

    public function filtered(User $user, array $filters): Builder
    {
        $query = $this->base($user);
        $tab = $filters['tab'] ?? 'tindakan';

        match ($tab) {
            'tindakan' => $user->role === UserRole::Dosen ? $query->awaitingSignatureOf($user) : $query->atActor($this->actorsOf($user)),
            'revisi' => $query->where('status', LetterStatus::Revision->value),
            'proses' => $query->where('status', LetterStatus::InProcess->value)
                ->when($user->role === UserRole::Dosen,
                    fn ($q) => $q->whereNotIn('letter_submissions.id', LetterSubmission::awaitingSignatureOf($user)->select('letter_submissions.id')),
                    fn ($q) => $q->whereNotIn('letter_submissions.id', LetterSubmission::atActor($this->actorsOf($user))->select('letter_submissions.id'))),
            'selesai' => $query->whereIn('status', [LetterStatus::Completed->value, LetterStatus::Rejected->value, LetterStatus::Cancelled->value]),
            default => $query,
        };

        return $query
            ->search($filters['q'] ?? null)
            ->when(filled($filters['type'] ?? null), fn ($q) => $q->where('letter_type_id', $filters['type']))
            ->when(filled($filters['status'] ?? null) && LetterStatus::tryFrom($filters['status']), fn ($q) => $q->where('status', $filters['status']));
    }

    /** @return array<string,int> hitungan tiap tab */
    public function tabCounts(User $user): array
    {
        $out = [];
        foreach (array_keys(self::TABS) as $tab) {
            $out[$tab] = $this->filtered($user, ['tab' => $tab])->count();
        }

        return $out;
    }
}
