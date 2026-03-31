<?php

namespace Database\Factories;

use App\Models\TipoMovimientoCaja;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoMovimientoCaja>
 */
class TipoMovimientoCajaFactory extends Factory
{
    protected $model = TipoMovimientoCaja::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('tipo_mov_caja_????'),
        ];
    }
}