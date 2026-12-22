<?php

namespace App\Modules\Surat\Services;

use App\Enums\UserRole;
use App\Models\User;
use App\Modules\Surat\Enums\StepActor;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Models\SignatoryAssignment;
use Illuminate\Support\Collection;

/** Menentukan siapa yang berwenang pada sebuah tahap (staf berdasarkan wilayah; penandatangan berdasarkan penugasan). */
class SignatoryResolver
{
    public function assignmentFor(User $user, LetterSubmission $submission, StepActor $actor): ?SignatoryAssignment
    {
        if (! $actor->isSignature() || $user->role !== UserRole::Dosen || ! $user->is_active) {
            return null;
        }

        return SignatoryAssignment::covering($submission, $actor)->where('user_id', $user->id)->first();
    }

    /** Apakah pengguna petugas yang wilayah kerjanya mencakup pengajuan ini pada tahap review tersebut. */
    public function staffCovers(User $user, LetterSubmission $submission, StepActor $actor): bool
    {
        if (! $user->is_active || $actor->isSignature() || $user->role !== $actor->role()) {
            return false;
        }
        $profile = $user->staffProfile;

        return $actor->isProdi()
            ? $profile?->study_program_id === $submission->study_program_id
            : $profile?->faculty_id === $submission->faculty_id;
    }

    public function canAct(User $user, LetterSubmission $submission, StepActor $actor): bool
    {
        return $actor->isSignature()
            ? $this->assignmentFor($user, $submission, $actor) !== null
            : $this->staffCovers($user, $submission, $actor);
    }

    /** Semua pengguna yang dapat mengerjakan tahap ini (untuk notifikasi). @return Collection<int,User> */
    public function actorsFor(LetterSubmission $submission, StepActor $actor): Collection
    {
        if ($actor->isSignature()) {
            $ids = SignatoryAssignment::covering($submission, $actor)->pluck('user_id');

            return User::whereIn('id', $ids)->where('is_active', true)->get();
        }

        return User::where('role', $actor->role()->value)->where('is_active', true)
            ->whereHas('staffProfile', fn ($q) => $actor->isProdi()
                ? $q->where('study_program_id', $submission->study_program_id)
                : $q->where('faculty_id', $submission->faculty_id))
            ->get();
    }
}
