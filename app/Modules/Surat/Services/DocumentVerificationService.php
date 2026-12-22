<?php

namespace App\Modules\Surat\Services;

use App\Modules\Surat\Enums\LetterStatus;
use App\Modules\Surat\Models\DocumentVerificationToken;
use Illuminate\Support\Facades\Storage;

/** Hasil verifikasi publik atas token pada QR Code dokumen. */
class DocumentVerificationService
{
    public function __construct(private DocumentIntegrityService $integrity) {}

    /**
     * @return array{found:bool, valid:bool, checks:array<string,bool>, reason:?string, token:?DocumentVerificationToken}
     */
    public function verify(string $tokenValue): array
    {
        $token = DocumentVerificationToken::with(['submission.letterType', 'submission.faculty', 'submission.studyProgram', 'signature'])
            ->where('token', $tokenValue)->first();

        if (! $token || ! $token->signature) {
            return ['found' => false, 'valid' => false, 'checks' => [], 'reason' => 'Token verifikasi tidak ditemukan.', 'token' => null];
        }
        $s = $token->submission;
        $sig = $token->signature;

        $checks = [
            'signature_active' => $sig->isActive(),
            'signature_authentic' => $this->integrity->signatureIsAuthentic($sig),
            'content_unchanged' => $sig->revision_no === $s->revision_no && hash_equals($sig->document_hash, $this->integrity->documentHash($s)),
            'document_completed' => $s->status === LetterStatus::Completed,
            'file_intact' => $s->final_pdf_path !== null
                && Storage::disk('local')->exists($s->final_pdf_path)
                && hash_equals((string) $s->final_pdf_hash, hash('sha256', Storage::disk('local')->get($s->final_pdf_path))),
        ];

        $reason = match (true) {
            ! $checks['signature_active'] => 'Tanda tangan ini telah dicabut karena dokumen direvisi.',
            ! $checks['signature_authentic'] => 'Data tanda tangan tidak sesuai (kemungkinan diubah).',
            ! $checks['content_unchanged'] => 'Isi dokumen berbeda dari saat ditandatangani.',
            ! $checks['file_intact'] && $checks['document_completed'] => 'Berkas PDF akhir tidak sesuai dengan catatan sistem.',
            default => null,
        };

        $token->increment('verify_count');
        $token->update(['last_verified_at' => now()]);

        return [
            'found' => true,
            'valid' => $reason === null && $checks['document_completed'],
            'checks' => $checks,
            'reason' => $reason ?? (! $checks['document_completed'] ? 'Dokumen belum selesai seluruh tahap persetujuannya.' : null),
            'token' => $token,
        ];
    }
}
