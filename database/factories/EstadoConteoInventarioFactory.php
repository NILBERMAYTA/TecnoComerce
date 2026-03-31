<?php

namespace Database\Factories;

use App\Models\EstadoConteoInventario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoConteoInventario>
 */
class EstadoConteoInventarioFactory extends Factory
{
    protected $model = EstadoConteoInventario::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('estado_conteo_????'),
        ];
    }
}