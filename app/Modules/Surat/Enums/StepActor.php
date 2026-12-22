<?php

namespace App\Modules\Surat\Enums;

use App\Enums\UserRole;

/** Pelaku pada satu tahap alur persetujuan surat. */
enum StepActor: string
{
    case ProdiReview = 'prodi_review';
    case ProdiSign = 'prodi_sign';
    case DekanatReview = 'dekanat_review';
    case DekanatSign = 'dekanat_sign';

    public function label(): string
    {
        return match ($this) {
            self::ProdiReview => 'Pemeriksaan Program Studi',
            self::ProdiSign => 'Tanda Tangan Ketua Program Studi',
            self::DekanatReview => 'Pemrosesan Dekanat Fakultas',
            self::DekanatSign => 'Tanda Tangan Dekan / Pejabat Berwenang',
        };
    }

    /** Kalimat status yang dibaca mahasiswa ketika tahap ini sedang berjalan. */
    public function waitingMessage(): string
    {
        return match ($this) {
            self::ProdiReview => 'Menunggu pemeriksaan Petugas Program Studi',
            self::ProdiSign => 'Menunggu tanda tangan Ketua Program Studi',
            self::DekanatReview => 'Sedang diproses di Dekanat Fakultas',
            self::DekanatSign => 'Menunggu tanda tangan Dekan atau pejabat berwenang',
        };
    }

    public function isSignature(): bool
    {
        return in_array($this, [self::ProdiSign, self::DekanatSign], true);
    }

    public function isProdi(): bool
    {
        return in_array($this, [self::ProdiReview, self::ProdiSign], true);
    }

    /** Role yang mengerjakan tahap ini (penandatangan = dosen dengan penugasan). */
    public function role(): UserRole
    {
        return match ($this) {
            self::ProdiReview => UserRole::PetugasProdi,
            self::DekanatReview => UserRole::PetugasDekanat,
            self::ProdiSign, self::DekanatSign => UserRole::Dosen,
        };
    }

    /** @return array<string,string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $a) => [$a->value => $a->label()])->all();
    }
}
