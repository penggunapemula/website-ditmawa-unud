<?php

namespace App\Modules\Chat\Enums;

enum GuidanceStatus: string
{
    case Requested = 'requested';
    case Scheduled = 'scheduled';
    case Rejected = 'rejected';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Requested => 'Menunggu Dosen',
            self::Scheduled => 'Terjadwal',
            self::Rejected => 'Ditolak',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Requested => 'warning',
            self::Scheduled => 'info',
            self::Rejected => 'danger',
            self::Completed => 'success',
            self::Cancelled => 'neutral',
        };
    }

    public function isOpen(): bool
    {
        return in_array($this, [self::Requested, self::Scheduled], true);
    }
}
