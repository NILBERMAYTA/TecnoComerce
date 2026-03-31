<?php

namespace Database\Factories;

use App\Models\EstadoReposicion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoReposicion>
 */
class EstadoReposicionFactory extends Factory
{
    protected $model = EstadoReposicion::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('estado_reposicion_????'),
        ];
    }
}