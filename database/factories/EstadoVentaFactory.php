<?php

namespace Database\Factories;

use App\Models\EstadoVenta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoVenta>
 */
class EstadoVentaFactory extends Factory
{
    protected $model = EstadoVenta::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('estado_venta_????'),
        ];
    }
}