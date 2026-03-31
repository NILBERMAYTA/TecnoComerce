<?php

namespace Database\Factories;

use App\Models\TipoAjusteInventario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoAjusteInventario>
 */
class TipoAjusteInventarioFactory extends Factory
{
    protected $model = TipoAjusteInventario::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('tipo_ajuste_????'),
        ];
    }
}