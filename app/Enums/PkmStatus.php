<?php

namespace App\Enums;

enum PkmStatus: string
{
    case Draft = 'draft';
    case WaitingLecturer = 'waiting_lecturer';
    case RevisionLecturer = 'revision_lecturer';
    case RejectedLecturer = 'rejected_lecturer';
    case WaitingAdmin = 'waiting_admin';
    case RevisionAdmin = 'revision_admin';
    case RejectedAdmin = 'rejected_admin';
    case InternalSelection = 'internal_selection';
    case FailedInternal = 'failed_internal';
    case WaitingExternal = 'waiting_external';
    case Funded = 'funded';
    case NotFunded = 'not_funded';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::WaitingLecturer => 'Menunggu Persetujuan Dosen',
            self::RevisionLecturer => 'Perlu Revisi (Dosen)',
            self::RejectedLecturer => 'Ditolak Dosen',
            self::WaitingAdmin => 'Menunggu Pemeriksaan Admin',
            self::RevisionAdmin => 'Perlu Revisi (Admin)',
            self::RejectedAdmin => 'Ditolak Admin',
            self::InternalSelection => 'Seleksi Internal Kampus',
            self::FailedInternal => 'Tidak Lolos Seleksi Internal',
            self::WaitingExternal => 'Menunggu Hasil Seleksi Eksternal',
            self::Funded => 'Lolos / Didanai',
            self::NotFunded => 'Tidak Lolos / Tidak Didanai',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'bg-gray-100 text-gray-700',
            self::WaitingLecturer, self::WaitingAdmin, self::InternalSelection, self::WaitingExternal => 'bg-blue-100 text-blue-700',
            self::RevisionLecturer, self::RevisionAdmin => 'bg-amber-100 text-amber-700',
            self::RejectedLecturer, self::RejectedAdmin, self::FailedInternal, self::NotFunded => 'bg-red-100 text-red-700',
            self::Funded => 'bg-green-100 text-green-700',
        };
    }

    public function isEditable(): bool
    {
        return in_array($this, [self::Draft, self::RevisionLecturer, self::RevisionAdmin], true);
    }

    public function submitTarget(): ?self
    {
        return match ($this) {
            self::Draft, self::RevisionLecturer => self::WaitingLecturer,
            self::RevisionAdmin => self::WaitingAdmin,
            default => null,
        };
    }
}
