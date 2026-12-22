<?php

namespace App\Enums;

enum ReviewDecision: string
{
    case Approved = 'approved';
    case NeedsRevision = 'needs_revision';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Approved => 'Disetujui',
            self::NeedsRevision => 'Perlu Revisi',
            self::Rejected => 'Ditolak',
        };
    }
}
