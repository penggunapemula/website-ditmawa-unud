<?php

namespace Database\Factories;

use App\Modules\PKM\Models\PkmScheme;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PkmScheme> */
class PkmSchemeFactory extends Factory
{
    protected $model = PkmScheme::class;

    public function definition(): array
    {
        return [
            'code' => 'PKM-'.strtoupper(fake()->unique()->lexify('???')),
            'name' => fake()->words(3, true),
            'min_members' => 2,
            'max_members' => 5,
            'is_active' => true,
        ];
    }
}
