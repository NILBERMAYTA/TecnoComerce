<?php

namespace Database\Factories;

use App\Models\EstadoComision;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoComision>
 */
class EstadoComisionFactory extends Factory
{
    protected $model = EstadoComision::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('estado_comision_????'),
        ];
    }
}