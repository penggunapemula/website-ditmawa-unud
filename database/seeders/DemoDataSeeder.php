<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Chat\Models\GuidanceSession;
use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Modules\Prestasi\Models\Achievement;
use App\Modules\Prestasi\Models\AchievementCategory;
use App\Modules\Prestasi\Models\AchievementLevel;
use Illuminate\Database\Seeder;

/**
 * Data contoh agar dashboard, galeri, dan laporan tidak kosong saat demo/presentasi.
 * Jalankan setelah seeder dasar:  php artisan db:seed --class=DemoDataSeeder
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', 'mahasiswa')->orderBy('id')->get();
        $lecturers = User::where('role', 'dosen')->orderBy('id')->get();
        if ($students->isEmpty() || $lecturers->isEmpty()) {
            $this->command?->warn('Jalankan UserSeeder terlebih dahulu.');

            return;
        }

        $levels = AchievementLevel::pluck('id', 'name');
        $cats = AchievementCategory::pluck('id', 'name');
        $cat = fn (string $n) => $cats[$n] ?? $cats->first();
        $lvl = fn (string $n) => $levels[$n] ?? $levels->first();

        $rows = [
            ['Juara 1 Gemastik — Pengembangan Perangkat Lunak', 'Kemdikbudristek', 'Nasional', 'Akademik', 'Juara 1', AchievementStatus::Approved, true, -20],
            ['Medali Perak Kejuaraan Pencak Silat Mahasiswa', 'POMDA Bali', 'Daerah/Provinsi', 'Non-Akademik (Seni & Olahraga)', 'Perak', AchievementStatus::Approved, true, -45],
            ['Juara 2 Lomba Desain Poster Digital', 'Himpunan Mahasiswa TI', 'Kampus', 'Non-Akademik (Seni & Olahraga)', 'Juara 2', AchievementStatus::Approved, true, -70],
            ['Finalis Hackathon Smart City Indonesia', 'Kominfo', 'Nasional', 'Akademik', 'Finalis', AchievementStatus::Approved, true, -100],
            ['Best Paper — Seminar Nasional Teknologi', 'Universitas Udayana', 'Nasional', 'Akademik', 'Best Paper', AchievementStatus::WaitingAdmin, false, -6],
            ['Juara 3 Debat Bahasa Inggris Antar Kampus', 'English Club UNUD', 'Daerah/Provinsi', 'Akademik', 'Juara 3', AchievementStatus::WaitingLecturer, false, -3],
            ['Peserta Terbaik Program Pertukaran Pelajar', 'Kampus Merdeka', 'Internasional', 'Akademik', 'Peserta terbaik', AchievementStatus::RevisionLecturer, false, -9],
            ['Juara Harapan Lomba Karya Tulis Ilmiah', 'LKTI Nasional', 'Nasional', 'Akademik', 'Harapan 1', AchievementStatus::Draft, false, -1],
        ];

        foreach ($rows as $i => [$title, $organizer, $level, $category, $rank, $status, $published, $days]) {
            Achievement::updateOrCreate(['title' => $title], [
                'student_id' => $students[$i % $students->count()]->id,
                'supervisor_id' => $lecturers[$i % $lecturers->count()]->id,
                'category_id' => $cat($category), 'level_id' => $lvl($level),
                'organizer' => $organizer, 'event_date' => now()->addDays($days - 5)->toDateString(), 'rank' => $rank,
                'description' => 'Prestasi contoh untuk keperluan demonstrasi sistem.',
                'status' => $status, 'published_at' => $published ? now()->addDays($days) : null,
            ]);
        }

        $student = $students->first();
        $lecturer = $lecturers->first();
        $sessions = [
            ['Konsultasi judul PKM-K', 'scheduled', now()->addDays(2)->setTime(10, 0), null],
            ['Review draft proposal bab 1–2', 'requested', null, now()->addDays(5)->setTime(13, 30)],
            ['Evaluasi uji coba prototipe', 'completed', now()->subDays(6)->setTime(9, 0), null],
        ];
        foreach ($sessions as [$topic, $status, $scheduled, $proposed]) {
            GuidanceSession::updateOrCreate(['student_id' => $student->id, 'lecturer_id' => $lecturer->id, 'topic' => $topic], [
                'mode' => 'offline', 'location' => 'Ruang Dosen, Gedung FT',
                'proposed_at' => $proposed ?? $scheduled, 'scheduled_at' => $scheduled, 'status' => $status,
                'decided_at' => $status === 'requested' ? null : now()->subDays(8),
                'completed_at' => $status === 'completed' ? $scheduled : null,
                'result_notes' => $status === 'completed' ? 'Prototipe berjalan baik; perlu perbaikan antarmuka dan pengujian pengguna.' : null,
                'next_steps' => $status === 'completed' ? 'Perbaiki UI, lakukan uji pengguna minggu depan.' : null,
            ]);
        }
    }
}
