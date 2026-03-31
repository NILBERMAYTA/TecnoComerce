<?php

namespace Database\Factories;

use App\Models\ConteoInventario;
use App\Models\EstadoConteoInventario;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ConteoInventario>
 */
class ConteoInventarioFactory extends Factory
{
    protected $model = ConteoInventario::class;

    public function definition(): array
    {
        return [
            'fecha_conteo' => fake()->dateTimeBetween('-1 month', 'now'),
            'nombre' => fake()->words(3, true),
            'estado_conteo_inventario_id' => EstadoConteoInventario::factory(),
            'observacion' => fake()->optional()->paragraph(),
            'registrado_por' => User::factory(),
        ];
    }
}