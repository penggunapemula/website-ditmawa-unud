<?php

namespace App\Modules\PKM\Enums;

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
    case ReadyToSubmit = 'ready_to_submit';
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
            self::ReadyToSubmit => 'Siap Diajukan Nasional',
            self::WaitingExternal => 'Menunggu Hasil Seleksi Eksternal',
            self::Funded => 'Lolos / Didanai',
            self::NotFunded => 'Tidak Lolos / Tidak Didanai',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'badge-neutral',
            self::WaitingLecturer, self::WaitingAdmin, self::InternalSelection, self::ReadyToSubmit, self::WaitingExternal => 'badge-info',
            self::RevisionLecturer, self::RevisionAdmin => 'badge-warning',
            self::RejectedLecturer, self::RejectedAdmin, self::FailedInternal, self::NotFunded => 'badge-danger',
            self::Funded => 'badge-success',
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
