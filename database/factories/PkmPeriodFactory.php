<?php

namespace Database\Factories;

use App\Modules\PKM\Models\PkmPeriod;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PkmPeriod> */
class PkmPeriodFactory extends Factory
{
    protected $model = PkmPeriod::class;

    public function definition(): array
    {
        return [
            'name' => 'Periode '.fake()->year(),
            'open_at' => now()->subDay(),
            'close_at' => now()->addMonth(),
            'is_active' => true,
        ];
    }

    public function closed(): static
    {
        return $this->state(['open_at' => now()->subMonth(), 'close_at' => now()->subDay()]);
    }
}
