<?php

namespace Database\Factories;

use App\Models\EstadoLote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoLote>
 */
class EstadoLoteFactory extends Factory
{
    protected $model = EstadoLote::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('estado_lote_????'),
        ];
    }
}