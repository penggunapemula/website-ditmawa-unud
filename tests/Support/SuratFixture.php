<?php

namespace Tests\Support;

use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Models\User;
use App\Modules\Surat\Models\LetterType;
use App\Modules\Surat\Models\SignatoryAssignment;
use Database\Seeders\LetterTypeSeeder;

/** Data uji modul Surat: fakultas FT (Prodi TI & TE), petugas, penandatangan, dan seluruh jenis surat bawaan. */
class SuratFixture
{
    public Faculty $faculty;

    public StudyProgram $ti;

    public StudyProgram $te;

    public User $admin;

    public User $student;

    public User $petugasProdi;

    public User $petugasDekanat;

    public User $kaprodi;

    public User $dekan;

    public static function make(): self
    {
        $f = new self;
        $f->faculty = Faculty::create(['code' => 'FT', 'name' => 'Fakultas Teknik']);
        $f->ti = StudyProgram::create(['faculty_id' => $f->faculty->id, 'code' => 'TI', 'name' => 'Teknologi Informasi', 'level' => 'S1']);
        $f->te = StudyProgram::create(['faculty_id' => $f->faculty->id, 'code' => 'TE', 'name' => 'Teknik Elektro', 'level' => 'S1']);

        $f->admin = User::factory()->admin()->create();
        $f->student = $f->student($f->ti, '2508561001');
        $f->petugasProdi = User::factory()->petugasProdi()->create();
        $f->petugasProdi->staffProfile()->create(['study_program_id' => $f->ti->id, 'faculty_id' => $f->faculty->id]);
        $f->petugasDekanat = User::factory()->petugasDekanat()->create();
        $f->petugasDekanat->staffProfile()->create(['faculty_id' => $f->faculty->id]);

        $f->kaprodi = User::factory()->dosen()->create();
        $f->kaprodi->lecturerProfile()->create(['nidn' => '0011223301', 'faculty_id' => $f->faculty->id]);
        $f->dekan = User::factory()->dosen()->create();
        $f->dekan->lecturerProfile()->create(['nidn' => '0011223302', 'faculty_id' => $f->faculty->id]);
        SignatoryAssignment::create(['user_id' => $f->kaprodi->id, 'actor' => 'prodi_sign', 'study_program_id' => $f->ti->id, 'position_title' => 'Koordinator Program Studi Teknologi Informasi', 'is_active' => true]);
        SignatoryAssignment::create(['user_id' => $f->dekan->id, 'actor' => 'dekanat_sign', 'faculty_id' => $f->faculty->id, 'position_title' => 'Dekan Fakultas Teknik', 'is_active' => true]);

        (new LetterTypeSeeder)->run();

        return $f;
    }

    public function student(StudyProgram $prodi, string $nim): User
    {
        $u = User::factory()->mahasiswa()->create();
        $u->studentProfile()->create(['nim' => $nim, 'study_program_id' => $prodi->id, 'entry_year' => 2025, 'phone' => '081234567890']);

        return $u;
    }

    public function type(string $code): LetterType
    {
        return LetterType::where('code', $code)->firstOrFail();
    }

    /** Data form dasar yang valid untuk jenis surat tertentu. */
    public function payload(string $code = 'SKA'): array
    {
        $data = [
            'purpose' => 'Pengurusan beasiswa',
            'necessity' => 'Melengkapi berkas pendaftaran beasiswa tahun 2026',
            'addressed_to' => 'Yayasan Beasiswa',
            'submission_date' => now()->toDateString(),
            'additional_info' => null,
            'form' => [],
        ];
        foreach ($this->type($code)->extraFields() as $field) {
            $data['form'][$field['key']] = match ($field['type']) {
                'date' => '2026-12-20',
                'number' => '50',
                default => 'Isian '.$field['key'],
            };
        }

        return $data;
    }
}
