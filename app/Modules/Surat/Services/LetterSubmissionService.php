<?php

namespace App\Modules\Surat\Services;

use App\Models\User;
use App\Modules\Surat\Enums\LetterStatus;
use App\Modules\Surat\Exceptions\WorkflowException;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Models\LetterType;
use App\Support\ActivityLogger;
use App\Support\PrivateFileStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/** Pembuatan, revisi, dan pembatalan pengajuan oleh mahasiswa. */
class LetterSubmissionService
{
    public function __construct(
        private LetterNumberService $numbers,
        private LetterTemplateRenderer $renderer,
        private LetterWorkflowService $workflow,
        private PrivateFileStorage $files,
        private ActivityLogger $log,
    ) {}

    /**
     * @param  array<string,mixed>  $data  purpose, necessity, addressed_to, submission_date, additional_info, form
     * @param  array<string,UploadedFile>  $uploads  requirement_key => file
     */
    public function create(User $student, LetterType $type, array $data, array $uploads): LetterSubmission
    {
        $profile = $student->studentProfile?->loadMissing('studyProgram.faculty');
        if (! $profile?->studyProgram) {
            throw new WorkflowException('Profil program studi Anda belum lengkap. Hubungi admin.');
        }
        if (! $type->is_active || $type->workflows()->doesntExist()) {
            throw new WorkflowException('Jenis surat ini belum dapat diajukan.');
        }

        return DB::transaction(function () use ($student, $type, $data, $uploads, $profile) {
            $submission = LetterSubmission::create([
                'registration_number' => $this->numbers->registrationNumber(),
                'letter_type_id' => $type->id,
                'student_id' => $student->id,
                'study_program_id' => $profile->study_program_id,
                'faculty_id' => $profile->studyProgram->faculty_id,
                'purpose' => $data['purpose'],
                'necessity' => $data['necessity'],
                'addressed_to' => $data['addressed_to'],
                'submission_date' => $data['submission_date'],
                'additional_info' => $data['additional_info'] ?? null,
                'form_data' => $data['form'] ?? null,
                'student_snapshot' => $this->snapshot($student),
                'status' => LetterStatus::InProcess,
                'revision_no' => 1,
                'submitted_at' => now(),
            ]);

            $this->storeUploads($submission, $student, $uploads);
            $this->freezeBody($submission);
            $this->log->log($student, 'surat.submitted', "Mengajukan {$type->name} ({$submission->registration_number})", $submission);
            $this->workflow->start($submission, $student, resubmitted: false);

            return $submission;
        });
    }

    /** Mahasiswa mengirim ulang setelah revisi: tanda tangan lama dicabut dan alur dimulai dari awal. */
    public function resubmit(LetterSubmission $submission, User $student, array $data, array $uploads): LetterSubmission
    {
        return DB::transaction(function () use ($submission, $student, $data, $uploads) {
            $s = LetterSubmission::whereKey($submission->id)->lockForUpdate()->firstOrFail();
            if ($s->student_id !== $student->id || ! $s->status->isEditable()) {
                throw new WorkflowException('Pengajuan ini tidak dapat direvisi.');
            }

            $previousRevision = $s->revision_no;
            $s->signatures()->whereNull('revoked_at')->update(['revoked_at' => now(), 'revoked_reason' => 'Dokumen direvisi oleh mahasiswa']);

            $s->fill([
                'purpose' => $data['purpose'],
                'necessity' => $data['necessity'],
                'addressed_to' => $data['addressed_to'],
                'submission_date' => $data['submission_date'],
                'additional_info' => $data['additional_info'] ?? null,
                'form_data' => $data['form'] ?? null,
                'student_snapshot' => $this->snapshot($student),
                'revision_no' => $previousRevision + 1,
            ])->save();

            // Dokumen lama yang tidak diganti ikut dibawa ke revisi baru.
            $replaced = array_keys($uploads);
            foreach ($s->documents()->where('revision_no', $previousRevision)->get() as $doc) {
                if (! in_array($doc->requirement_key, $replaced, true)) {
                    $copy = $doc->replicate();
                    $copy->revision_no = $s->revision_no;
                    $copy->save();
                }
            }
            $this->storeUploads($s, $student, $uploads);
            $this->freezeBody($s);
            $this->log->log($student, 'surat.resubmitted', "Mengirim ulang revisi {$s->registration_number}", $s);
            $this->workflow->start($s, $student, resubmitted: true);

            return $s;
        });
    }

    public function cancel(LetterSubmission $submission, User $student): void
    {
        $this->workflow->cancel($submission, $student);
    }

    /** @return array<string,mixed> */
    private function snapshot(User $student): array
    {
        $profile = $student->studentProfile->loadMissing('studyProgram.faculty');

        return [
            'name' => $student->name,
            'email' => $student->email,
            'nim' => $profile->nim,
            'phone' => $profile->phone,
            'entry_year' => $profile->entry_year,
            'study_program' => $profile->studyProgram->name,
            'level' => $profile->studyProgram->level,
            'faculty' => $profile->studyProgram->faculty->name,
        ];
    }

    private function freezeBody(LetterSubmission $submission): void
    {
        $submission->loadMissing('letterType.template');
        $template = $submission->letterType->template?->body
            ?? "Dengan ini menerangkan bahwa:\n\n> Nama | {{nama}}\n> NIM | {{nim}}\n> Program Studi | {{prodi}}\n\nSurat ini dibuat untuk keperluan {{keperluan}}.";
        $submission->update(['rendered_body' => $this->renderer->render($template, $submission)]);
    }

    /** @param array<string,UploadedFile> $uploads */
    private function storeUploads(LetterSubmission $submission, User $by, array $uploads): void
    {
        foreach ($uploads as $key => $file) {
            $meta = $this->files->store($file, 'surat/'.$submission->id);
            $submission->documents()->create([
                'requirement_key' => $key,
                'kind' => 'requirement',
                'original_name' => $meta['original_name'],
                'file_path' => $meta['file_path'],
                'mime_type' => $meta['mime_type'],
                'file_size' => $meta['file_size'],
                'sha256' => hash_file('sha256', $file->getRealPath()),
                'uploaded_by' => $by->id,
                'revision_no' => $submission->revision_no,
            ]);
        }
    }
}
