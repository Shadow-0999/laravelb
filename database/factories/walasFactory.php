<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\guru;
use App\Models\walas;

class WalasFactory extends Factory
{
    protected $model = walas::class;

    public function definition(): array
    {
        return [
            'jenjang'     => $this->faker->randomElement(['X', 'XI', 'XII']),
            'namakelas'   => $this->faker->randomElement(['A', 'B', 'C']),
            'tahunajaran' => '2025/2026',
            'idguru'      => guru::factory(),
        ];
    }
}
