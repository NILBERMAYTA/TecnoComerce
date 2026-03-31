<?php

namespace Database\Factories;

use App\Models\EstadoCompra;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoCompra>
 */
class EstadoCompraFactory extends Factory
{
    protected $model = EstadoCompra::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('estado_compra_????'),
        ];
    }
}