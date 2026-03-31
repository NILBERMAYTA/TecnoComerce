<?php

namespace Database\Factories;

use App\Models\Caja;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Caja>
 */
class CajaFactory extends Factory
{
    protected $model = Caja::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->bothify('Caja-##'),
            'descripcion' => fake()->optional()->sentence(),
            'activa' => true,
        ];
    }
}