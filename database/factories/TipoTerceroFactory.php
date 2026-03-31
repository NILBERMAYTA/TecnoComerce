<?php

namespace Database\Factories;

use App\Models\TipoTercero;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoTercero>
 */
class TipoTerceroFactory extends Factory
{
    protected $model = TipoTercero::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('tipo_tercero_????'),
        ];
    }
}