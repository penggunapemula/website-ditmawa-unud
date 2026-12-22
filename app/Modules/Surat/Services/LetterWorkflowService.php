<?php

namespace App\Modules\Surat\Services;

use App\Models\User;
use App\Modules\Surat\Enums\ApprovalDecision;
use App\Modules\Surat\Enums\LetterStatus;
use App\Modules\Surat\Enums\StepActor;
use App\Modules\Surat\Events\LetterStatusChanged;
use App\Modules\Surat\Exceptions\WorkflowException;
use App\Modules\Surat\Models\LetterApproval;
use App\Modules\Surat\Models\LetterSignature;
use App\Modules\Surat\Models\LetterStatusHistory;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Services\Signing\SignatureProvider;
use App\Support\ActivityLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Mesin alur persetujuan surat. Setiap aksi: transaksi + penguncian baris, validasi tahap
 * yang diharapkan (mencegah persetujuan ganda / form basi), pencatatan approval, riwayat, dan audit log.
 */
class LetterWorkflowService
{
    public function __construct(
        private SignatoryResolver $resolver,
        private LetterNumberService $numbers,
        private LetterPdfService $pdf,
        private SignatureProvider $provider,
        private DocumentIntegrityService $integrity,
        private ActivityLogger $log,
    ) {}

    /** Memulai (atau mengulang) alur dari tahap pertama. */
    public function start(LetterSubmission $s, User $by, bool $resubmitted): void
    {
        $s->loadMissing('letterType.workflows');
        $first = $s->letterType->workflows->sortBy('step_order')->first();
        if (! $first) {
            throw new WorkflowException('Alur persetujuan jenis surat ini belum diatur.');
        }
        $from = $resubmitted ? LetterStatus::Revision : null;

        $s->update(['status' => LetterStatus::InProcess, 'current_step_order' => $first->step_order, 'last_note' => null]);
        $this->history($s, $from, null, $first->step_order, $resubmitted ? 'Revisi dikirim ulang' : 'Pengajuan berhasil dikirim', null, $by);
        if ($first->actor->isSignature()) {
            $this->ensureLetterNumber($s);
        }
        LetterStatusChanged::dispatch($s, $resubmitted ? 'resubmitted' : 'submitted', null, null, $first->actor);
    }

    /** Petugas menyatakan pemeriksaan selesai dan meneruskan ke tahap berikutnya. */
    public function forward(LetterSubmission $submission, User $actor, int $expectedStep, ?string $note): LetterSubmission
    {
        return DB::transaction(function () use ($submission, $actor, $expectedStep, $note) {
            $s = $this->lockForAction($submission, $actor, $expectedStep);
            $step = $s->currentStep();
            if ($step->actor->isSignature()) {
                throw new WorkflowException('Tahap tanda tangan hanya dapat diselesaikan melalui penandatanganan.');
            }
            $this->recordApproval($s, $step, $actor, ApprovalDecision::Approved, $note);
            $this->log->log($actor, 'surat.forwarded', "Meneruskan {$s->registration_number} dari tahap {$step->actor->label()}", $s);

            return $this->moveNext($s, $step->actor, $actor, 'forwarded', $note, 'Diteruskan: '.$step->actor->label());
        });
    }

    /** Pejabat berwenang menyetujui dan menandatangani secara elektronik. */
    public function sign(LetterSubmission $submission, User $actor, int $expectedStep, string $password, ?string $note): LetterSubmission
    {
        if (! Hash::check($password, $actor->password)) {
            throw ValidationException::withMessages(['password' => 'Kata sandi tidak sesuai. Penandatanganan dibatalkan.']);
        }

        return DB::transaction(function () use ($submission, $actor, $expectedStep, $note) {
            $s = $this->lockForAction($submission, $actor, $expectedStep);
            $step = $s->currentStep();
            if (! $step->actor->isSignature()) {
                throw new WorkflowException('Tahap ini bukan tahap tanda tangan.');
            }
            $assignment = $this->resolver->assignmentFor($actor, $s, $step->actor)
                ?? throw new AuthorizationException('Anda tidak memiliki penugasan penandatangan untuk surat ini.');

            $this->ensureLetterNumber($s);
            $approval = $this->recordApproval($s, $step, $actor, ApprovalDecision::Approved, $note);
            $signature = $this->provider->sign($s, $actor, $assignment, $approval);
            $this->log->log($actor, 'surat.signed', "Menandatangani {$s->registration_number} sebagai {$assignment->position_title}", $s, [
                'signature_id' => $signature->id, 'provider' => $signature->provider, 'document_hash' => $signature->document_hash,
            ]);

            return $this->moveNext($s, $step->actor, $actor, 'signed', $note, 'Ditandatangani: '.$assignment->position_title);
        });
    }

    public function requestRevision(LetterSubmission $submission, User $actor, int $expectedStep, string $note): LetterSubmission
    {
        return DB::transaction(function () use ($submission, $actor, $expectedStep, $note) {
            $s = $this->lockForAction($submission, $actor, $expectedStep);
            $step = $s->currentStep();
            $this->recordApproval($s, $step, $actor, ApprovalDecision::Revision, $note);

            return $this->finishWith($s, LetterStatus::Revision, 'revision', $actor, $note, 'Dikembalikan untuk revisi', $step->actor);
        });
    }

    public function reject(LetterSubmission $submission, User $actor, int $expectedStep, string $note): LetterSubmission
    {
        return DB::transaction(function () use ($submission, $actor, $expectedStep, $note) {
            $s = $this->lockForAction($submission, $actor, $expectedStep);
            $step = $s->currentStep();
            $this->recordApproval($s, $step, $actor, ApprovalDecision::Rejected, $note);

            return $this->finishWith($s, LetterStatus::Rejected, 'rejected', $actor, $note, 'Pengajuan ditolak', $step->actor);
        });
    }

    public function cancel(LetterSubmission $submission, User $student): void
    {
        DB::transaction(function () use ($submission, $student) {
            $s = LetterSubmission::whereKey($submission->id)->lockForUpdate()->firstOrFail();
            if ($s->student_id !== $student->id) {
                throw new AuthorizationException;
            }
            if ($s->status->isFinal() || $s->signatures()->whereNull('revoked_at')->exists()) {
                throw new WorkflowException('Pengajuan tidak dapat dibatalkan karena sudah final atau sudah ditandatangani.');
            }
            $this->finishWith($s, LetterStatus::Cancelled, 'cancelled', $student, null, 'Pengajuan dibatalkan oleh mahasiswa', null);
        });
    }

    /** Mengunci baris dan memastikan aktor berwenang pada tahap yang masih sama dengan yang ia lihat. */
    private function lockForAction(LetterSubmission $submission, User $actor, int $expectedStep): LetterSubmission
    {
        $s = LetterSubmission::with('letterType.workflows')->whereKey($submission->id)->lockForUpdate()->firstOrFail();
        if ($s->status !== LetterStatus::InProcess || $s->current_step_order === null) {
            throw new WorkflowException('Pengajuan ini tidak sedang menunggu tindakan.');
        }
        if ($s->current_step_order !== $expectedStep) {
            throw new WorkflowException('Status pengajuan sudah berubah. Muat ulang halaman lalu periksa kembali.');
        }
        $step = $s->currentStep();
        if (! $step || ! $this->resolver->canAct($actor, $s, $step->actor)) {
            throw new AuthorizationException('Anda tidak berwenang memproses tahap ini.');
        }

        return $s;
    }

    private function recordApproval(LetterSubmission $s, $step, User $actor, ApprovalDecision $decision, ?string $note): LetterApproval
    {
        if (LetterApproval::where('letter_submission_id', $s->id)->where('revision_no', $s->revision_no)->where('step_order', $step->step_order)->exists()) {
            throw new WorkflowException('Tahap ini sudah diproses.');
        }

        return LetterApproval::create([
            'letter_submission_id' => $s->id,
            'letter_workflow_id' => $step->id,
            'step_order' => $step->step_order,
            'step_actor' => $step->actor->value,
            'revision_no' => $s->revision_no,
            'actor_id' => $actor->id,
            'decision' => $decision->value,
            'note' => $note,
            'acted_at' => now(),
        ]);
    }

    private function moveNext(LetterSubmission $s, StepActor $fromActor, User $by, string $kind, ?string $note, string $title): LetterSubmission
    {
        $next = $s->letterType->workflows->where('step_order', '>', $s->current_step_order)->sortBy('step_order')->first();
        if (! $next) {
            return $this->complete($s, $fromActor, $by, $note);
        }

        $fromStep = $s->current_step_order;
        $s->update(['current_step_order' => $next->step_order, 'last_note' => $note]);
        if ($next->actor->isSignature()) {
            $this->ensureLetterNumber($s);
        }
        $this->history($s, LetterStatus::InProcess, $fromStep, $next->step_order, $title, $note, $by);
        LetterStatusChanged::dispatch($s, $kind, $note, $fromActor, $next->actor);

        return $s->refresh();
    }

    private function complete(LetterSubmission $s, StepActor $fromActor, User $by, ?string $note): LetterSubmission
    {
        $fromStep = $s->current_step_order;
        $this->ensureLetterNumber($s);
        $s->load('signatures.verificationToken');

        $binary = $this->pdf->render($s, final: true);
        $path = "surat/{$s->id}/surat-final-rev{$s->revision_no}.pdf";
        Storage::disk('local')->put($path, $binary);
        $doc = $s->finalDocuments()->create([
            'kind' => 'final',
            'original_name' => 'Surat-'.str_replace('/', '-', $s->letter_number).'.pdf',
            'file_path' => $path,
            'mime_type' => 'application/pdf',
            'file_size' => strlen($binary),
            'sha256' => hash('sha256', $binary),
            'uploaded_by' => $by->id,
            'revision_no' => $s->revision_no,
        ]);

        $s->update([
            'status' => LetterStatus::Completed,
            'current_step_order' => null,
            'completed_at' => now(),
            'final_pdf_path' => $path,
            'final_pdf_hash' => $doc->sha256,
            'last_note' => $note,
        ]);
        $this->history($s, LetterStatus::InProcess, $fromStep, null, 'Surat selesai dan siap diunduh', $note, $by, $doc->id);
        LetterStatusChanged::dispatch($s, 'completed', $note, $fromActor, null);

        return $s->refresh();
    }

    private function finishWith(LetterSubmission $s, LetterStatus $status, string $kind, User $by, ?string $note, string $title, ?StepActor $actor): LetterSubmission
    {
        $fromStep = $s->current_step_order;
        $from = $s->status;
        $s->update(['status' => $status, 'current_step_order' => $status === LetterStatus::Revision ? $fromStep : null, 'last_note' => $note]);
        $this->history($s, $from, $fromStep, null, $title, $note, $by);
        $this->log->log($by, 'surat.'.$kind, "{$title}: {$s->registration_number}", $s);
        LetterStatusChanged::dispatch($s, $kind, $note, $actor, null);

        return $s->refresh();
    }

    /** Nomor resmi diberikan sekali, saat surat mencapai tahap tanda tangan pertama. */
    private function ensureLetterNumber(LetterSubmission $s): void
    {
        if ($s->letter_number) {
            return;
        }
        $s->loadMissing(['letterType', 'faculty']);
        $s->update(['letter_number' => $this->numbers->letterNumber($s->letterType, $s->faculty_id, $s->faculty->code)]);
    }

    private function history(LetterSubmission $s, ?LetterStatus $from, ?int $fromStep, ?int $toStep, string $title, ?string $note, ?User $by, ?int $documentId = null): void
    {
        LetterStatusHistory::create([
            'letter_submission_id' => $s->id,
            'from_status' => $from?->value,
            'to_status' => $s->fresh()->status->value,
            'from_step_order' => $fromStep,
            'to_step_order' => $toStep,
            'title' => $title,
            'note' => $note,
            'changed_by' => $by?->id,
            'letter_document_id' => $documentId,
        ]);
    }
}
