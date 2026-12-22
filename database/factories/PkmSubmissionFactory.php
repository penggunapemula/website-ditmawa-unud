<?php

namespace Database\Factories;

use App\Modules\PKM\Enums\PkmStatus;
use App\Models\User;
use App\Modules\PKM\Models\PkmPeriod;
use App\Modules\PKM\Models\PkmScheme;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Models\PkmTeam;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PkmSubmission> */
class PkmSubmissionFactory extends Factory
{
    protected $model = PkmSubmission::class;

    public function definition(): array
    {
        return [
            'team_id' => fn () => $this->makeTeam()->id,
            'title' => fake()->sentence(5),
            'abstract' => fake()->paragraph(),
            'status' => PkmStatus::Draft,
        ];
    }

    public function status(PkmStatus $status): static
    {
        return $this->state(['status' => $status]);
    }

    /** Tim dengan ketua, 1 anggota, dan 1 dosen pembimbing. */
    private function makeTeam(): PkmTeam
    {
        $leader = User::factory()->mahasiswa()->create();
        $team = PkmTeam::create([
            'period_id' => PkmPeriod::factory()->create()->id,
            'scheme_id' => PkmScheme::factory()->create()->id,
            'leader_id' => $leader->id,
            'name' => fake()->words(2, true),
        ]);
        $team->members()->create(['user_id' => $leader->id, 'role' => 'ketua']);
        $team->members()->create(['user_id' => User::factory()->mahasiswa()->create()->id]);
        $team->supervisors()->create(['lecturer_id' => User::factory()->dosen()->create()->id]);

        return $team;
    }
}
