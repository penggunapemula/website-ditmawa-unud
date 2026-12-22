<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Faculty;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

/** Data master akademik: tahun ajaran, fakultas, program studi. */
class AcademicYearSeeder extends Seeder
{
    public function run(): void
    {
        AcademicYear::updateOrCreate(['name' => '2026/2027'], ['is_active' => true]);

        $ft = Faculty::updateOrCreate(['code' => 'FT'], ['name' => 'Fakultas Teknik']);
        Faculty::updateOrCreate(['code' => 'FMIPA'], ['name' => 'Fakultas Matematika dan Ilmu Pengetahuan Alam']);

        StudyProgram::updateOrCreate(['code' => 'TI'], ['faculty_id' => $ft->id, 'name' => 'Teknologi Informasi', 'level' => 'S1']);
        StudyProgram::updateOrCreate(['code' => 'TE'], ['faculty_id' => $ft->id, 'name' => 'Teknik Elektro', 'level' => 'S1']);
    }
}
