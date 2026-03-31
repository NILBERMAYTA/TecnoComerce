<?php

namespace Database\Factories;

use App\Models\TipoMovimientoInventario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoMovimientoInventario>
 */
class TipoMovimientoInventarioFactory extends Factory
{
    protected $model = TipoMovimientoInventario::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('tipo_mov_inv_????'),
        ];
    }
}