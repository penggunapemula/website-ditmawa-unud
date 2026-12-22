<?php

namespace Database\Factories;

use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Models\User;
use App\Modules\Prestasi\Models\Achievement;
use App\Modules\Prestasi\Models\AchievementCategory;
use App\Modules\Prestasi\Models\AchievementLevel;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Achievement> */
class AchievementFactory extends Factory
{
    protected $model = Achievement::class;

    public function definition(): array
    {
        return [
            'student_id' => User::factory()->mahasiswa(),
            'supervisor_id' => User::factory()->dosen(),
            'category_id' => AchievementCategory::firstOrCreate(['name' => 'Akademik']),
            'level_id' => AchievementLevel::firstOrCreate(['name' => 'Nasional'], ['sort_order' => 3]),
            'title' => fake()->sentence(4),
            'organizer' => fake()->company(),
            'event_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'rank' => 'Juara 1',
            'status' => AchievementStatus::Draft,
        ];
    }

    public function status(AchievementStatus $status): static
    {
        return $this->state(['status' => $status]);
    }
}
