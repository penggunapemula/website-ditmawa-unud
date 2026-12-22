<?php

namespace App\Modules\Surat\Services\Signing;

use App\Models\User;
use App\Modules\Surat\Models\LetterApproval;
use App\Modules\Surat\Models\LetterSignature;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Models\SignatoryAssignment;

/**
 * Kontrak penyedia tanda tangan. Implementasi bawaan: persetujuan elektronik internal.
 * Integrasi PSrE tersertifikasi dapat ditambahkan dengan implementasi baru tanpa mengubah alur.
 */
interface SignatureProvider
{
    public function name(): string;

    /** true bila hasil tanda tangan memiliki sertifikat elektronik dari PSrE yang diakui. */
    public function isCertified(): bool;

    public function sign(LetterSubmission $submission, User $signer, SignatoryAssignment $assignment, LetterApproval $approval): LetterSignature;
}
