<?php

namespace Database\Factories;

use App\Models\CategoriaMovimientoCaja;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CategoriaMovimientoCaja>
 */
class CategoriaMovimientoCajaFactory extends Factory
{
    protected $model = CategoriaMovimientoCaja::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('cat_mov_caja_????'),
        ];
    }
}