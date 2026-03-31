<?php

namespace Database\Factories;

use App\Models\EstadoPrestamo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoPrestamo>
 */
class EstadoPrestamoFactory extends Factory
{
    protected $model = EstadoPrestamo::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('estado_prestamo_????'),
        ];
    }
}