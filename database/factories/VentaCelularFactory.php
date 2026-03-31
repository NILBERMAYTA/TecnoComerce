<?php

namespace Database\Factories;

use App\Models\VentaCelular;
use App\Models\VentaDetalle;
use App\Models\CelularUnidad;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VentaCelular>
 */
class VentaCelularFactory extends Factory
{
    protected $model = VentaCelular::class;

    public function definition(): array
    {
        return [
            'venta_detalle_id' => VentaDetalle::factory(),
            'celular_unidad_id' => CelularUnidad::factory(),
            'foto_caja_venta' => fake()->boolean(60) ? fake()->lexify('venta_????.jpg') : null,
            'observacion' => fake()->optional()->sentence(),
        ];
    }
}
