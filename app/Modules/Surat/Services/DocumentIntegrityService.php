<?php

namespace App\Modules\Surat\Services;

use App\Modules\Surat\Models\LetterSignature;
use App\Modules\Surat\Models\LetterSubmission;

/** Hash isi dokumen dan hash tanda tangan (HMAC dengan APP_KEY) untuk deteksi perubahan. */
class DocumentIntegrityService
{
    /** Hash kanonik isi surat pada revisi tertentu. */
    public function documentHash(LetterSubmission $submission): string
    {
        $payload = [
            'registration_number' => $submission->registration_number,
            'letter_number' => $submission->letter_number,
            'type' => $submission->letterType->code,
            'revision_no' => (int) $submission->revision_no,
            'student' => $submission->student_snapshot,
            'purpose' => $submission->purpose,
            'necessity' => $submission->necessity,
            'addressed_to' => $submission->addressed_to,
            'additional_info' => $submission->additional_info,
            'form_data' => $submission->form_data,
            'body' => $submission->rendered_body,
            'attachments' => $submission->documents()
                ->where('revision_no', $submission->revision_no)
                ->orderBy('requirement_key')->orderBy('id')->pluck('sha256')->all(),
        ];

        return hash('sha256', json_encode($this->canonicalize($payload), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    public function signatureHash(string $documentHash, int $signerId, string $position, int $stepOrder, int $revisionNo, \Carbon\CarbonInterface $signedAt): string
    {
        return hash_hmac('sha256', implode('|', [$documentHash, $signerId, $position, $stepOrder, $revisionNo, $signedAt->copy()->utc()->format('Y-m-d\TH:i:s\Z')]), (string) config('app.key'));
    }

    public function signatureIsAuthentic(LetterSignature $signature): bool
    {
        $expected = $this->signatureHash(
            $signature->document_hash, $signature->signer_id, $signature->signer_position,
            $signature->step_order, $signature->revision_no, $signature->signed_at,
        );

        return hash_equals($expected, $signature->signature_hash);
    }

    private function canonicalize(mixed $value): mixed
    {
        if (is_array($value)) {
            $isList = array_is_list($value);
            $value = array_map(fn ($v) => $this->canonicalize($v), $value);
            if (! $isList) {
                ksort($value);
            }
        }

        return $value;
    }
}
