<?php

namespace App\Modules\Surat\Services\Signing;

use App\Models\User;
use App\Modules\Surat\Models\DocumentVerificationToken;
use App\Modules\Surat\Models\LetterApproval;
use App\Modules\Surat\Models\LetterSignature;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Models\SignatoryAssignment;
use App\Modules\Surat\Services\DocumentIntegrityService;
use Illuminate\Support\Str;

/**
 * Persetujuan elektronik internal: identitas penandatangan terautentikasi (login + kata sandi ulang),
 * hash isi dokumen, HMAC tanda tangan, dan token verifikasi. BUKAN tanda tangan tersertifikasi PSrE.
 */
class InternalSignatureProvider implements SignatureProvider
{
    public function __construct(private DocumentIntegrityService $integrity) {}

    public function name(): string
    {
        return 'internal';
    }

    public function isCertified(): bool
    {
        return false;
    }

    public function sign(LetterSubmission $submission, User $signer, SignatoryAssignment $assignment, LetterApproval $approval): LetterSignature
    {
        $signedAt = now();
        $documentHash = $this->integrity->documentHash($submission);

        $signature = LetterSignature::create([
            'letter_submission_id' => $submission->id,
            'letter_approval_id' => $approval->id,
            'step_order' => $approval->step_order,
            'revision_no' => $submission->revision_no,
            'signer_id' => $signer->id,
            'signatory_assignment_id' => $assignment->id,
            'signer_name' => $signer->name,
            'signer_position' => $assignment->position_title,
            'signer_identifier' => $signer->lecturerProfile?->nidn,
            'provider' => $this->name(),
            'document_hash' => $documentHash,
            'signature_hash' => $this->integrity->signatureHash($documentHash, $signer->id, $assignment->position_title, $approval->step_order, $submission->revision_no, $signedAt),
            'signed_at' => $signedAt,
            'ip_address' => request()?->ip(),
            'user_agent' => Str::limit((string) request()?->userAgent(), 250, ''),
        ]);

        DocumentVerificationToken::create([
            'token' => Str::random(40),
            'letter_submission_id' => $submission->id,
            'letter_signature_id' => $signature->id,
        ]);

        return $signature;
    }
}
