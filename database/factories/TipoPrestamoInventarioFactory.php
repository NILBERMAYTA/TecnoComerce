<?php

namespace Database\Factories;

use App\Models\TipoPrestamoInventario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoPrestamoInventario>
 */
class TipoPrestamoInventarioFactory extends Factory
{
    protected $model = TipoPrestamoInventario::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('tipo_prestamo_????'),
        ];
    }
}