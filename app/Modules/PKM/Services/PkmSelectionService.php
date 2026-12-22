<?php

namespace App\Modules\PKM\Services;

use App\Modules\PKM\Enums\PkmStatus;
use App\Models\User;
use App\Modules\PKM\Events\PkmStatusChanged;
use App\Modules\PKM\Models\PkmSubmission;
use App\Support\PrivateFileStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Seleksi internal kampus, pencatatan ke SIMBELMAWA, dan hasil seleksi eksternal. */
class PkmSelectionService
{
    public function __construct(private PrivateFileStorage $files, private PkmReviewService $reviews) {}

    /** Lolos internal => menunggu operator mengajukan proposal secara nasional. */
    public function recordInternalResult(PkmSubmission $submission, User $admin, bool $passed): PkmSubmission
    {
        $this->assertStatus($submission, PkmStatus::InternalSelection);
        $this->reviews->assertReadyForInternalDecision($submission);

        return $this->move(
            $submission, $admin,
            $passed ? PkmStatus::ReadyToSubmit : PkmStatus::FailedInternal,
        );
    }

    /** Status terkirim nasional hanya dapat dicatat dengan nomor referensi dan bukti. */
    public function recordNationalSubmission(PkmSubmission $submission, User $operator, array $data, UploadedFile $evidence): PkmSubmission
    {
        $this->assertStatus($submission, PkmStatus::ReadyToSubmit);

        return DB::transaction(function () use ($submission, $operator, $data, $evidence) {
            $from = $submission->status;
            $document = $submission->documents()->create(
                $this->files->store($evidence, "pkm/{$submission->id}") + [
                    'type' => 'national_submission_evidence',
                    'uploaded_by' => $operator->id,
                ],
            );

            $submission->nationalSubmissions()->create([
                'external_system' => $data['external_system'],
                'external_reference' => $data['external_reference'],
                'submitted_at' => $data['submitted_at'],
                'submitted_by' => $operator->id,
                'evidence_document_id' => $document->id,
            ]);
            $submission->update(['status' => PkmStatus::WaitingExternal]);
            $submission->histories()->create([
                'from_status' => $from->value,
                'to_status' => PkmStatus::WaitingExternal->value,
                'changed_by' => $operator->id,
                'note' => "Pengajuan ke {$data['external_system']} dengan nomor {$data['external_reference']}.",
            ]);
            PkmStatusChanged::dispatch($submission, $from, PkmStatus::WaitingExternal, $operator);

            return $submission->refresh();
        });
    }

    public function recordExternalResult(PkmSubmission $submission, User $admin, bool $funded, array $data, UploadedFile $evidence): PkmSubmission
    {
        $this->assertStatus($submission, PkmStatus::WaitingExternal);
        $nationalSubmission = $submission->nationalSubmissions()->first();

        if (! $nationalSubmission) {
            throw ValidationException::withMessages(['status' => 'Catat metadata dan bukti submission nasional terlebih dahulu.']);
        }

        return DB::transaction(function () use ($submission, $admin, $funded, $data, $evidence, $nationalSubmission) {
            $document = $submission->documents()->create(
                $this->files->store($evidence, "pkm/{$submission->id}") + [
                    'type' => 'national_result_evidence',
                    'uploaded_by' => $admin->id,
                ],
            );
            $nationalSubmission->update([
                'result_status' => $funded ? 'funded' : 'not_funded',
                'result_announcement_date' => $data['result_announcement_date'],
                'result_evidence_document_id' => $document->id,
                'result_recorded_by' => $admin->id,
            ]);

            $from = $submission->status;
            $to = $funded ? PkmStatus::Funded : PkmStatus::NotFunded;
            $submission->update(['status' => $to, 'external_result_at' => now()]);
            $submission->histories()->create([
                'from_status' => $from->value,
                'to_status' => $to->value,
                'changed_by' => $admin->id,
                'note' => 'Hasil seleksi nasional dicatat dengan bukti pengumuman resmi.',
            ]);
            PkmStatusChanged::dispatch($submission, $from, $to, $admin);

            return $submission->refresh();
        });
    }

    private function assertStatus(PkmSubmission $s, PkmStatus $expected): void
    {
        if ($s->status !== $expected) {
            throw ValidationException::withMessages(['status' => 'Status proposal tidak sesuai untuk tindakan ini.']);
        }
    }

    private function move(PkmSubmission $s, User $admin, PkmStatus $to, array $extra = []): PkmSubmission
    {
        return DB::transaction(function () use ($s, $admin, $to, $extra) {
            $from = $s->status;
            $s->update(['status' => $to] + $extra);
            $s->histories()->create(['from_status' => $from->value, 'to_status' => $to->value, 'changed_by' => $admin->id]);
            PkmStatusChanged::dispatch($s, $from, $to, $admin);

            return $s;
        });
    }
}
