<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\guru;   // ✅ tambahkan ini
use App\Models\walas;

/**
 *  @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\konten>
 */
class kelasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'idwalas' => 1,
            'idsiswa' => 1
        ];
    }
}
