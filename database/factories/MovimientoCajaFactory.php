<?php

namespace Database\Factories;

use App\Models\MovimientoCaja;
use App\Models\AperturaCaja;
use App\Models\TipoMovimientoCaja;
use App\Models\CategoriaMovimientoCaja;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MovimientoCaja>
 */
class MovimientoCajaFactory extends Factory
{
    protected $model = MovimientoCaja::class;

    public function definition(): array
    {
        return [
            'apertura_caja_id' => AperturaCaja::factory(),
            'fecha_movimiento' => fake()->dateTimeBetween('-1 month', 'now'),
            'tipo_movimiento_caja_id' => TipoMovimientoCaja::factory(),
            'categoria_movimiento_caja_id' => CategoriaMovimientoCaja::factory(),
            'referencia_tipo' => fake()->optional()->randomElement(['venta', 'compra', 'ajuste']),
            'referencia_id' => fake()->optional()->numberBetween(1, 500),
            'monto_bs' => fake()->randomFloat(2, 10, 3000),
            'descripcion' => fake()->optional()->sentence(),
            'registrado_por' => User::factory(),
        ];
    }
}