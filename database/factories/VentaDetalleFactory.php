<?php

namespace Database\Factories;

use App\Models\VentaDetalle;
use App\Models\Venta;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VentaDetalle>
 */
class VentaDetalleFactory extends Factory
{
    protected $model = VentaDetalle::class;

    public function definition(): array
    {
        return [
            'venta_id' => Venta::factory(),
            'producto_id' => Producto::factory(),
            'cantidad' => fake()->numberBetween(1, 5),
            'precio_unitario_bs' => fake()->randomFloat(2, 100, 4000),
            'subtotal_bs' => fake()->randomFloat(2, 100, 8000),
            'costo_total_bs' => fake()->randomFloat(2, 50, 5000),
            'ganancia_bruta_bs' => fake()->randomFloat(2, 10, 1000),
        ];
    }
}