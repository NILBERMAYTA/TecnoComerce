<?php

namespace Database\Factories;

use App\Models\VentaDetalleLote;
use App\Models\VentaDetalle;
use App\Models\LoteInventario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VentaDetalleLote>
 */
class VentaDetalleLoteFactory extends Factory
{
    protected $model = VentaDetalleLote::class;

    public function definition(): array
    {
        return [
            'venta_detalle_id' => VentaDetalle::factory(),
            'lote_id' => LoteInventario::factory(),
            'cantidad' => fake()->numberBetween(1, 3),
            'costo_unitario_bs' => fake()->randomFloat(2, 50, 2000),
            'costo_total_bs' => fake()->randomFloat(2, 50, 6000),
        ];
    }
}