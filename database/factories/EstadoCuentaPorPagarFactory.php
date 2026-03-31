<?php

namespace Database\Factories;

use App\Models\EstadoCuentaPorPagar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoCuentaPorPagar>
 */
class EstadoCuentaPorPagarFactory extends Factory
{
    protected $model = EstadoCuentaPorPagar::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('estado_cxp_????'),
        ];
    }
}