<?php

namespace Database\Factories;

use App\Models\ConteoInventarioDetalle;
use App\Models\ConteoInventario;
use App\Models\Producto;
use App\Models\LoteInventario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ConteoInventarioDetalle>
 */
class ConteoInventarioDetalleFactory extends Factory
{
    protected $model = ConteoInventarioDetalle::class;

    public function definition(): array
    {
        return [
            'conteo_id' => ConteoInventario::factory(),
            'producto_id' => Producto::factory(),
            'lote_id' => fake()->boolean(70) ? LoteInventario::factory() : null,
            'stock_sistema' => fake()->numberBetween(0, 30),
            'stock_fisico' => fake()->numberBetween(0, 30),
            'diferencia' => fake()->numberBetween(-10, 10),
            'observacion' => fake()->optional()->sentence(),
        ];
    }
}