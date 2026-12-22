<?php

namespace App\Enums;

enum AchievementStatus: string
{
    case Draft = 'draft';
    case WaitingLecturer = 'waiting_lecturer';
    case RevisionLecturer = 'revision_lecturer';
    case RejectedLecturer = 'rejected_lecturer';
    case WaitingAdmin = 'waiting_admin';
    case RevisionAdmin = 'revision_admin';
    case RejectedAdmin = 'rejected_admin';
    case Approved = 'approved';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::WaitingLecturer => 'Menunggu Verifikasi Dosen',
            self::RevisionLecturer => 'Perlu Revisi (Dosen)',
            self::RejectedLecturer => 'Ditolak Dosen',
            self::WaitingAdmin => 'Menunggu Verifikasi Admin',
            self::RevisionAdmin => 'Perlu Revisi (Admin)',
            self::RejectedAdmin => 'Ditolak Admin',
            self::Approved => 'Disetujui & Dipublikasikan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'bg-gray-100 text-gray-700',
            self::WaitingLecturer, self::WaitingAdmin => 'bg-blue-100 text-blue-700',
            self::RevisionLecturer, self::RevisionAdmin => 'bg-amber-100 text-amber-700',
            self::RejectedLecturer, self::RejectedAdmin => 'bg-red-100 text-red-700',
            self::Approved => 'bg-green-100 text-green-700',
        };
    }

    /** Status yang masih boleh diedit oleh mahasiswa. */
    public function isEditable(): bool
    {
        return in_array($this, [self::Draft, self::RevisionLecturer, self::RevisionAdmin], true);
    }

    /** Status tujuan ketika mahasiswa mengirim/mengirim ulang pengajuan. */
    public function submitTarget(): ?self
    {
        return match ($this) {
            self::Draft, self::RevisionLecturer => self::WaitingLecturer,
            self::RevisionAdmin => self::WaitingAdmin,
            default => null,
        };
    }
}
