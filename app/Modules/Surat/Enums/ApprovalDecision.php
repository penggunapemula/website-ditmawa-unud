<?php

namespace App\Modules\Surat\Enums;

enum ApprovalDecision: string
{
    case Approved = 'approved';
    case Revision = 'revision';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Approved => 'Disetujui',
            self::Revision => 'Dikembalikan untuk revisi',
            self::Rejected => 'Ditolak',
        };
    }
}
