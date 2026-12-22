<?php

namespace App\Modules\Surat\Services\Signing;

use App\Models\User;
use App\Modules\Surat\Exceptions\WorkflowException;
use App\Modules\Surat\Models\LetterApproval;
use App\Modules\Surat\Models\LetterSignature;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Models\SignatoryAssignment;

/**
 * TITIK INTEGRASI PSrE (belum diimplementasikan).
 *
 * Isi class ini setelah institusi memiliki kerja sama, kredensial, dan dokumentasi API resmi dari
 * penyelenggara sertifikasi elektronik yang diakui (mis. melalui BSrE). Aplikasi sengaja menolak
 * dipakai pada mode ini agar tidak ada klaim TTE tersertifikasi yang palsu.
 */
class PsreSignatureProvider implements SignatureProvider
{
    public function name(): string
    {
        return 'psre';
    }

    public function isCertified(): bool
    {
        return true;
    }

    public function sign(LetterSubmission $submission, User $signer, SignatoryAssignment $assignment, LetterApproval $approval): LetterSignature
    {
        throw new WorkflowException('Integrasi PSrE belum dikonfigurasi. Gunakan SURAT_SIGNATURE_PROVIDER=internal.');
    }
}
