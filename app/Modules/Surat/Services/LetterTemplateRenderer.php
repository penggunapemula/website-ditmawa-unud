<?php

namespace App\Modules\Surat\Services;

use App\Models\AcademicYear;
use App\Modules\Surat\Models\LetterSubmission;

/**
 * Mengisi placeholder template. Baris yang diawali ">" dirender sebagai baris "Label | Nilai"
 * (dua kolom) pada PDF, misalnya:  > Nama | {{nama}}
 */
class LetterTemplateRenderer
{
    /** @return array<string,string> placeholder => deskripsi */
    public static function placeholders(): array
    {
        return [
            'nama' => 'Nama lengkap mahasiswa',
            'nim' => 'NIM',
            'prodi' => 'Program studi',
            'jenjang' => 'Jenjang (S1, D3, dst.)',
            'fakultas' => 'Fakultas',
            'angkatan' => 'Tahun angkatan',
            'email' => 'Email mahasiswa',
            'telepon' => 'Nomor telepon',
            'tahun_akademik' => 'Tahun akademik aktif',
            'tujuan' => 'Tujuan pembuatan surat',
            'keperluan' => 'Keperluan surat',
            'ditujukan' => 'Ditujukan kepada',
            'tanggal_pengajuan' => 'Tanggal pengajuan',
            'informasi_tambahan' => 'Informasi tambahan',
            'extra.<kunci>' => 'Isian formulir tambahan jenis surat',
        ];
    }

    public function render(string $template, LetterSubmission $submission): string
    {
        $snap = $submission->student_snapshot ?? [];
        $map = [
            'nama' => $snap['name'] ?? '',
            'nim' => $snap['nim'] ?? '',
            'prodi' => $snap['study_program'] ?? '',
            'jenjang' => $snap['level'] ?? '',
            'fakultas' => $snap['faculty'] ?? '',
            'angkatan' => (string) ($snap['entry_year'] ?? ''),
            'email' => $snap['email'] ?? '',
            'telepon' => $snap['phone'] ?? '-',
            'tahun_akademik' => AcademicYear::where('is_active', true)->value('name') ?? '-',
            'tujuan' => $submission->purpose,
            'keperluan' => $submission->necessity,
            'ditujukan' => $submission->addressed_to,
            'tanggal_pengajuan' => $submission->submission_date->locale('id')->translatedFormat('j F Y'),
            'informasi_tambahan' => $submission->additional_info ?? '-',
        ];
        foreach ($submission->letterType->extraFields() as $field) {
            $map['extra.'.$field['key']] = $submission->formValue($field);
        }

        return preg_replace_callback('/\{\{\s*([a-z0-9_.\-]+)\s*\}\}/i', fn ($m) => $map[$m[1]] ?? '-', $template);
    }
}
