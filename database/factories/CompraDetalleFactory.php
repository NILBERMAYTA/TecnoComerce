<?php

namespace Database\Factories;

use App\Models\CompraDetalle;
use App\Models\Compra;
use App\Models\Producto;
use App\Models\Moneda;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompraDetalle>
 */
class CompraDetalleFactory extends Factory
{
    protected $model = CompraDetalle::class;

    public function definition(): array
    {
        return [
            'compra_id' => Compra::factory(),
            'producto_id' => Producto::factory(),
            'cantidad' => fake()->numberBetween(1, 20),
            'costo_unitario_original' => fake()->randomFloat(2, 50, 2000),
            'moneda_id' => Moneda::factory(),
            'tipo_cambio_aplicado' => fake()->randomFloat(4, 1, 20),
            'costo_unitario_bs' => fake()->randomFloat(2, 50, 2000),
            'subtotal_bs' => fake()->randomFloat(2, 50, 10000),
        ];
    }
}