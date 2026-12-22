<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Surat\Enums\LetterStatus;
use App\Modules\Surat\Models\LetterSubmission;
use App\Modules\Surat\Models\LetterType;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LetterSubmission> */
class LetterSubmissionFactory extends Factory
{
    protected $model = LetterSubmission::class;

    public function definition(): array
    {
        return [
            'registration_number' => 'SRT-'.now()->year.'-'.str_pad((string) fake()->unique()->numberBetween(1, 999999), 6, '0', STR_PAD_LEFT),
            'letter_type_id' => LetterType::factory(),
            'student_id' => User::factory()->mahasiswa(),
            'purpose' => fake()->sentence(3),
            'necessity' => fake()->sentence(8),
            'addressed_to' => 'Pimpinan '.fake()->company(),
            'submission_date' => now()->toDateString(),
            'status' => LetterStatus::InProcess,
            'current_step_order' => 1,
            'revision_no' => 1,
            'submitted_at' => now(),
            'rendered_body' => "Dengan ini menerangkan bahwa:\n\n> Nama | Contoh\n> NIM | 000\n\nSurat ini untuk keperluan uji.",
            'student_snapshot' => ['name' => 'Contoh', 'nim' => '000', 'study_program' => 'Teknologi Informasi', 'faculty' => 'Fakultas Teknik', 'level' => 'S1', 'email' => 'x@y.z'],
        ];
    }
}
