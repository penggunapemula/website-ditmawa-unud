<?php

namespace App\Modules\Surat\Enums;

enum LetterStatus: string
{
    case InProcess = 'in_process';
    case Revision = 'revision';
    case Rejected = 'rejected';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::InProcess => 'Sedang Diproses',
            self::Revision => 'Perlu Revisi',
            self::Rejected => 'Ditolak',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    /** Nama tone badge (didefinisikan di resources/css/app.css). */
    public function tone(): string
    {
        return match ($this) {
            self::InProcess => 'info',
            self::Revision => 'warning',
            self::Rejected => 'danger',
            self::Completed => 'success',
            self::Cancelled => 'neutral',
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Rejected, self::Completed, self::Cancelled], true);
    }

    /** Mahasiswa boleh mengubah isi pengajuan hanya saat diminta revisi. */
    public function isEditable(): bool
    {
        return $this === self::Revision;
    }
}
