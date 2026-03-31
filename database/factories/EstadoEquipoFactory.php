<?php

namespace Database\Factories;

use App\Models\EstadoEquipo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoEquipo>
 */
class EstadoEquipoFactory extends Factory
{
    protected $model = EstadoEquipo::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('estado_equipo_????'),
        ];
    }
}