<?php

namespace Database\Factories;

use App\Models\LoteInventario;
use App\Models\Producto;
use App\Models\CompraDetalle;
use App\Models\Proveedor;
use App\Models\Moneda;
use App\Models\EstadoLote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LoteInventario>
 */
class LoteInventarioFactory extends Factory
{
    protected $model = LoteInventario::class;

    public function definition(): array
    {
        return [
            'producto_id' => Producto::factory(),
            'compra_detalle_id' => CompraDetalle::factory(),
            'proveedor_id' => Proveedor::factory(),
            'fecha_ingreso' => fake()->dateTimeBetween('-2 months', 'now'),
            'cantidad_inicial' => fake()->numberBetween(1, 20),
            'cantidad_disponible' => fake()->numberBetween(0, 20),
            'costo_unitario_bs' => fake()->randomFloat(2, 50, 2000),
            'moneda_origen_id' => Moneda::factory(),
            'costo_unitario_origen' => fake()->randomFloat(2, 50, 2000),
            'tipo_cambio_aplicado' => fake()->randomFloat(4, 1, 20),
            'estado_lote_id' => EstadoLote::factory(),
        ];
    }
}