<?php

namespace Database\Factories;

use App\Models\CelularUnidad;
use App\Models\Producto;
use App\Models\LoteInventario;
use App\Models\EstadoEquipo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CelularUnidad>
 */
class CelularUnidadFactory extends Factory
{
    protected $model = CelularUnidad::class;

    public function definition(): array
    {
        return [
            'producto_id' => Producto::factory(),
            'lote_id' => LoteInventario::factory(),
            'imei_1' => fake()->unique()->numerify('###############'),
            'imei_2' => fake()->boolean(50) ? fake()->unique()->numerify('###############') : null,
            'numero_serial' => fake()->boolean(60) ? fake()->unique()->bothify('SER-########') : null,
            'capacidad' => fake()->optional()->randomElement(['64GB', '128GB', '256GB']),
            'color' => fake()->optional()->safeColorName(),
            'estado_equipo_id' => EstadoEquipo::factory(),
            'foto_caja' => fake()->boolean(60) ? fake()->lexify('caja_????.jpg') : null,
            'observacion' => fake()->optional()->sentence(),
        ];
    }
}
