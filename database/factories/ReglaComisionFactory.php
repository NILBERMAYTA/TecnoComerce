<?php

namespace Database\Factories;

use App\Models\ReglaComision;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReglaComision>
 */
class ReglaComisionFactory extends Factory
{
    protected $model = ReglaComision::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->words(3, true),
            'ganancia_min_bs' => fake()->randomFloat(2, 0, 500),
            'ganancia_max_bs' => fake()->optional()->randomFloat(2, 500, 5000),
            'porcentaje' => fake()->randomFloat(2, 1, 25),
            'vigencia_desde' => fake()->date(),
            'vigencia_hasta' => fake()->optional()->date(),
            'activa' => true,
        ];
    }
}