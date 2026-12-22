<?php

namespace Database\Factories;

use App\Modules\Surat\Models\LetterType;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LetterType> */
class LetterTypeFactory extends Factory
{
    protected $model = LetterType::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->lexify('???')),
            'name' => 'Surat '.fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
            'required_documents' => [['key' => 'ktm', 'label' => 'Kartu Tanda Mahasiswa', 'required' => true]],
            'extra_fields' => [],
            'is_active' => true,
        ];
    }
}
