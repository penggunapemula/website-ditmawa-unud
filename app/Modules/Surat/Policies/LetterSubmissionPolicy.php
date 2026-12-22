<?php

namespace App\Modules\Surat\Policies;

use App\Enums\UserRole;
use App\Models\User;
use App\Modules\Surat\Enums\LetterStatus;
use App\Modules\Surat\Models\LetterDocument;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Services\SignatoryResolver;

class LetterSubmissionPolicy
{
    public function __construct(private SignatoryResolver $resolver) {}

    public function view(User $user, LetterSubmission $s): bool
    {
        if (! $user->is_active) {
            return false;
        }

        return match ($user->role) {
            UserRole::Admin => true,
            UserRole::Mahasiswa => $s->student_id === $user->id,
            UserRole::PetugasProdi => $s->study_program_id === $user->staffProfile?->study_program_id,
            UserRole::PetugasDekanat => $s->faculty_id === $user->staffProfile?->faculty_id,
            UserRole::Dosen => LetterSubmission::accessibleTo($user)->whereKey($s->id)->exists(),
        };
    }

    public function update(User $user, LetterSubmission $s): bool
    {
        return $s->student_id === $user->id && $s->status->isEditable();
    }

    public function cancel(User $user, LetterSubmission $s): bool
    {
        return $s->student_id === $user->id && ! $s->status->isFinal()
            && ! $s->signatures()->whereNull('revoked_at')->exists();
    }

    /** Petugas/penandatangan yang sedang bertugas pada tahap berjalan. */
    public function process(User $user, LetterSubmission $s): bool
    {
        $actor = $s->currentActor();

        return $actor !== null && $this->resolver->canAct($user, $s, $actor);
    }

    public function sign(User $user, LetterSubmission $s): bool
    {
        $actor = $s->currentActor();

        return $actor !== null && $actor->isSignature() && $this->resolver->assignmentFor($user, $s, $actor) !== null;
    }

    /** PDF akhir hanya untuk surat selesai; pemilik dan pihak berwenang boleh mengunduh. */
    public function downloadFinal(User $user, LetterSubmission $s): bool
    {
        return $s->status === LetterStatus::Completed && $s->final_pdf_path !== null && $this->view($user, $s);
    }

    /** Pratinjau draf (sebelum final) bagi petugas/penandatangan/admin pada pengajuan yang boleh dilihat. */
    public function preview(User $user, LetterSubmission $s): bool
    {
        return $this->view($user, $s);
    }

    public function downloadDocument(User $user, LetterDocument $doc): bool
    {
        $s = $doc->submission;

        return $doc->kind === 'final' ? $this->downloadFinal($user, $s) : $this->view($user, $s);
    }
}
