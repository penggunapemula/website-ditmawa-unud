<?php

namespace App\Modules\Surat\Services;

use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Models\LetterType;

/** Penomoran: nomor registrasi (saat diajukan) dan nomor surat resmi (saat masuk tahap tanda tangan). */
class LetterNumberService
{
    public function registrationNumber(): string
    {
        $year = now()->year;
        $prefix = "SRT-{$year}-";
        $last = LetterSubmission::where('registration_number', 'like', $prefix.'%')
            ->orderByDesc('registration_number')->value('registration_number');
        $seq = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $seq, 6, '0', STR_PAD_LEFT);
    }

    /** Contoh: 012/UN14.FT/SKA/2026 */
    public function letterNumber(LetterType $type, int $facultyId, string $facultyCode): string
    {
        $year = now()->year;
        $suffix = "/UN14.{$facultyCode}/{$type->code}/{$year}";
        $count = LetterSubmission::where('faculty_id', $facultyId)
            ->where('letter_type_id', $type->id)
            ->where('letter_number', 'like', '%'.$suffix)->count();

        do {
            $count++;
            $number = str_pad((string) $count, 3, '0', STR_PAD_LEFT).$suffix;
        } while (LetterSubmission::where('letter_number', $number)->exists());

        return $number;
    }
}
