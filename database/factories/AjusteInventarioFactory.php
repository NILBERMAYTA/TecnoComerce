<?php

namespace Database\Factories;

use App\Models\AjusteInventario;
use App\Models\Producto;
use App\Models\LoteInventario;
use App\Models\TipoAjusteInventario;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AjusteInventario>
 */
class AjusteInventarioFactory extends Factory
{
    protected $model = AjusteInventario::class;

    public function definition(): array
    {
        return [
            'fecha_ajuste' => fake()->dateTimeBetween('-1 month', 'now'),
            'producto_id' => Producto::factory(),
            'lote_id' => fake()->boolean(70) ? LoteInventario::factory() : null,
            'tipo_ajuste_inventario_id' => TipoAjusteInventario::factory(),
            'cantidad' => fake()->numberBetween(1, 10),
            'costo_unitario_bs' => fake()->optional()->randomFloat(2, 10, 2000),
            'motivo' => fake()->sentence(),
            'autorizado_por' => fake()->boolean(50) ? User::factory() : null,
            'registrado_por' => User::factory(),
        ];
    }
}