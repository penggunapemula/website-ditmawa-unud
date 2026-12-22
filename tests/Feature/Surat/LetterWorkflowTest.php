<?php

use App\Models\User;
use App\Modules\Surat\Enums\LetterStatus;
use App\Modules\Surat\Exceptions\WorkflowException;
use App\Modules\Surat\Models\LetterSignature;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Services\DocumentVerificationService;
use App\Modules\Surat\Services\LetterPdfService;
use App\Modules\Surat\Services\LetterSubmissionService;
use App\Modules\Surat\Services\LetterWorkflowService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\Support\SuratFixture;

beforeEach(function () {
    Storage::fake('local');
    $this->fx = SuratFixture::make();
    $this->svc = app(LetterSubmissionService::class);
    $this->flow = app(LetterWorkflowService::class);
});

function submitLetter(string $code = 'SKA', ?User $student = null): LetterSubmission
{
    $fx = test()->fx;
    $uploads = [];
    foreach ($fx->type($code)->requiredDocuments() as $doc) {
        if ($doc['required']) {
            $uploads[$doc['key']] = UploadedFile::fake()->create($doc['key'].'.pdf', 50, 'application/pdf');
        }
    }

    return test()->svc->create($student ?? $fx->student, $fx->type($code), $fx->payload($code), $uploads);
}

it('creates a submission with unique registration number, history and frozen body', function () {
    $s = submitLetter();

    expect($s->status)->toBe(LetterStatus::InProcess)
        ->and($s->registration_number)->toMatch('/^SRT-\d{4}-\d{6}$/')
        ->and($s->current_step_order)->toBe(1)
        ->and($s->faculty_id)->toBe($this->fx->faculty->id)
        ->and($s->rendered_body)->toContain('2508561001')
        ->and($s->histories)->toHaveCount(1)
        ->and(submitLetter()->registration_number)->not->toBe($s->registration_number);

    expect($this->fx->student->notifications)->toHaveCount(2); // dua pengajuan pada test ini
    expect($this->fx->petugasProdi->notifications)->toHaveCount(2);
});

it('walks a two-step flow: prodi review then kaprodi signature then completes with final pdf', function () {
    $s = submitLetter('SKA');

    $this->flow->forward($s, $this->fx->petugasProdi, 1, 'Berkas lengkap');
    $s->refresh();
    expect($s->current_step_order)->toBe(2)->and($s->letter_number)->toMatch('#^001/UN14\.FT/SKA/\d{4}$#');
    expect($this->fx->kaprodi->notifications)->toHaveCount(1);

    $this->flow->sign($s, $this->fx->kaprodi, 2, 'password', null);
    $s->refresh();

    expect($s->status)->toBe(LetterStatus::Completed)
        ->and($s->final_pdf_hash)->toHaveLength(64)
        ->and($s->signatures)->toHaveCount(1);
    Storage::disk('local')->assertExists($s->final_pdf_path);
    expect(Storage::disk('local')->get($s->final_pdf_path))->toStartWith('%PDF');
    expect($s->approvals)->toHaveCount(2);
    expect($s->histories->first()->to_status)->toBe(LetterStatus::Completed);
});

it('supports a four-step flow across prodi and dekanat', function () {
    $s = submitLetter('PKL');
    $this->flow->forward($s, $this->fx->petugasProdi, 1, null);
    $this->flow->sign($s->refresh(), $this->fx->kaprodi, 2, 'password', null);
    expect($s->refresh()->current_step_order)->toBe(3)->and($s->status)->toBe(LetterStatus::InProcess);

    $this->flow->forward($s, $this->fx->petugasDekanat, 3, 'Diproses dekanat');
    $this->flow->sign($s->refresh(), $this->fx->dekan, 4, 'password', null);

    $s->refresh();
    expect($s->status)->toBe(LetterStatus::Completed)->and($s->signatures)->toHaveCount(2);
});

it('prevents double approval and stale form submission', function () {
    $s = submitLetter();
    $this->flow->forward($s, $this->fx->petugasProdi, 1, null);

    expect(fn () => $this->flow->forward($s, $this->fx->petugasProdi, 1, null))
        ->toThrow(WorkflowException::class);
});

it('rejects wrong password and unauthorized signers', function () {
    $s = submitLetter();
    $this->flow->forward($s, $this->fx->petugasProdi, 1, null);

    expect(fn () => $this->flow->sign($s->refresh(), $this->fx->kaprodi, 2, 'salah', null))->toThrow(ValidationException::class);
    expect($s->refresh()->signatures)->toHaveCount(0);

    // Dosen lain tanpa penugasan tidak boleh menandatangani.
    $other = User::factory()->dosen()->create();
    expect(fn () => $this->flow->sign($s->refresh(), $other, 2, 'password', null))->toThrow(AuthorizationException::class);
    // Dekan tidak berwenang pada tahap Kaprodi.
    expect(fn () => $this->flow->sign($s->refresh(), $this->fx->dekan, 2, 'password', null))->toThrow(AuthorizationException::class);
});

it('limits staff to their own study program and faculty', function () {
    $other = $this->fx->student($this->fx->te, '2508562001');
    $s = submitLetter('SKA', $other);

    // Petugas Prodi TI tidak dapat memproses surat mahasiswa Prodi TE.
    expect(fn () => $this->flow->forward($s, $this->fx->petugasProdi, 1, null))->toThrow(AuthorizationException::class);
    expect($this->fx->petugasProdi->can('view', $s))->toBeFalse();
    expect($this->fx->petugasDekanat->can('view', $s))->toBeTrue();
    expect(LetterSubmission::accessibleTo($this->fx->petugasProdi)->count())->toBe(0);
});

it('revision revokes signatures, increments revision and restarts the flow', function () {
    $s = submitLetter('PKL');
    $this->flow->forward($s, $this->fx->petugasProdi, 1, null);
    $this->flow->sign($s->refresh(), $this->fx->kaprodi, 2, 'password', null);
    $this->flow->requestRevision($s->refresh(), $this->fx->petugasDekanat, 3, 'Lampiran kurang jelas');

    $s->refresh();
    expect($s->status)->toBe(LetterStatus::Revision)->and($s->last_note)->toBe('Lampiran kurang jelas');

    $payload = $this->fx->payload('PKL');
    $payload['purpose'] = 'Tujuan diperbaiki';
    $this->svc->resubmit($s, $this->fx->student, $payload, []);

    $s->refresh();
    expect($s->revision_no)->toBe(2)
        ->and($s->status)->toBe(LetterStatus::InProcess)
        ->and($s->current_step_order)->toBe(1)
        ->and($s->signatures()->whereNull('revoked_at')->count())->toBe(0)
        ->and($s->signatures()->whereNotNull('revoked_at')->count())->toBe(1)
        ->and($s->documents()->where('revision_no', 2)->count())->toBe(2)
        ->and($s->letter_number)->not->toBeNull();

    // Siklus kedua bisa diselesaikan; unique per (revisi, tahap) tidak bentrok.
    $this->flow->forward($s, $this->fx->petugasProdi, 1, null);
    $this->flow->sign($s->refresh(), $this->fx->kaprodi, 2, 'password', null);
    $this->flow->forward($s->refresh(), $this->fx->petugasDekanat, 3, null);
    $this->flow->sign($s->refresh(), $this->fx->dekan, 4, 'password', null);
    expect($s->refresh()->status)->toBe(LetterStatus::Completed);
});

it('rejects a submission and blocks further action', function () {
    $s = submitLetter();
    $this->flow->reject($s, $this->fx->petugasProdi, 1, 'Tidak memenuhi syarat');
    expect($s->refresh()->status)->toBe(LetterStatus::Rejected);
    expect(fn () => $this->flow->forward($s, $this->fx->petugasProdi, 1, null))->toThrow(WorkflowException::class);
    expect($this->fx->student->notifications->pluck('data.title'))->toContain('Pengajuan ditolak');
});

it('lets the student cancel only before anything is signed', function () {
    $s = submitLetter();
    $this->svc->cancel($s, $this->fx->student);
    expect($s->refresh()->status)->toBe(LetterStatus::Cancelled);

    $s2 = submitLetter('PKL');
    $this->flow->forward($s2, $this->fx->petugasProdi, 1, null);
    $this->flow->sign($s2->refresh(), $this->fx->kaprodi, 2, 'password', null);
    expect(fn () => $this->svc->cancel($s2->refresh(), $this->fx->student))->toThrow(WorkflowException::class);
});

it('verifies a signed document and detects tampering', function () {
    $s = submitLetter('SKA');
    $this->flow->forward($s, $this->fx->petugasProdi, 1, null);
    $this->flow->sign($s->refresh(), $this->fx->kaprodi, 2, 'password', null);

    $token = $s->refresh()->signatures->first()->verificationToken->token;
    $verifier = app(DocumentVerificationService::class);

    $ok = $verifier->verify($token);
    expect($ok['valid'])->toBeTrue()->and($ok['checks'])->each->toBeTrue();
    expect($verifier->verify('tidak-ada')['found'])->toBeFalse();

    // Mengubah isi surat setelah ditandatangani -> verifikasi gagal.
    $s->update(['purpose' => 'Diubah diam-diam']);
    $tampered = $verifier->verify($token);
    expect($tampered['valid'])->toBeFalse()->and($tampered['checks']['content_unchanged'])->toBeFalse();
});

it('detects a modified final pdf file', function () {
    $s = submitLetter('SKA');
    $this->flow->forward($s, $this->fx->petugasProdi, 1, null);
    $this->flow->sign($s->refresh(), $this->fx->kaprodi, 2, 'password', null);
    $s->refresh();

    Storage::disk('local')->put($s->final_pdf_path, 'file diganti');
    $result = app(DocumentVerificationService::class)->verify($s->signatures->first()->verificationToken->token);
    expect($result['valid'])->toBeFalse()->and($result['checks']['file_intact'])->toBeFalse();
});

it('renders a draft preview pdf without signatures', function () {
    $s = submitLetter();
    $pdf = app(LetterPdfService::class)->render($s, final: false);
    expect($pdf)->toStartWith('%PDF')->and(strlen($pdf))->toBeGreaterThan(1000);
});

it('only exposes signature authority through active assignments', function () {
    $s = submitLetter();
    $this->flow->forward($s, $this->fx->petugasProdi, 1, null);

    expect($this->fx->kaprodi->can('sign', $s->refresh()))->toBeTrue();
    $this->fx->kaprodi->signatoryAssignments()->update(['is_active' => false]);
    expect($this->fx->kaprodi->fresh()->can('sign', $s))->toBeFalse();
});
