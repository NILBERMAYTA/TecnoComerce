<?php

namespace Database\Factories;

use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Models\LoteInventario;
use App\Models\TipoMovimientoInventario;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MovimientoInventario>
 */
class MovimientoInventarioFactory extends Factory
{
    protected $model = MovimientoInventario::class;

    public function definition(): array
    {
        return [
            'fecha_movimiento' => fake()->dateTimeBetween('-1 month', 'now'),
            'producto_id' => Producto::factory(),
            'lote_id' => fake()->boolean(70) ? LoteInventario::factory() : null,
            'tipo_movimiento_inventario_id' => TipoMovimientoInventario::factory(),
            'cantidad' => fake()->numberBetween(1, 20),
            'referencia_tipo' => fake()->optional()->randomElement(['compra', 'venta', 'ajuste', 'prestamo']),
            'referencia_id' => fake()->optional()->numberBetween(1, 500),
            'observacion' => fake()->optional()->sentence(),
            'registrado_por' => User::factory(),
        ];
    }
}