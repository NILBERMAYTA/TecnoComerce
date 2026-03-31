<?php

namespace Database\Factories;

use App\Models\EstadoAperturaCaja;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoAperturaCaja>
 */
class EstadoAperturaCajaFactory extends Factory
{
    protected $model = EstadoAperturaCaja::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('estado_apertura_????'),
        ];
    }
}