<?php

namespace Database\Factories;

use App\Models\CuentaPorPagar;
use App\Models\Proveedor;
use App\Models\Compra;
use App\Models\EstadoCuentaPorPagar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CuentaPorPagar>
 */
class CuentaPorPagarFactory extends Factory
{
    protected $model = CuentaPorPagar::class;

    public function definition(): array
    {
        return [
            'proveedor_id' => Proveedor::factory(),
            'compra_id' => fake()->boolean(60) ? Compra::factory() : null,
            'fecha_origen' => fake()->dateTimeBetween('-3 months', 'now'),
            'monto_total_bs' => fake()->randomFloat(2, 100, 5000),
            'saldo_bs' => fake()->randomFloat(2, 0, 5000),
            'fecha_vencimiento' => fake()->optional()->date(),
            'estado_cuenta_por_pagar_id' => EstadoCuentaPorPagar::factory(),
            'observacion' => fake()->optional()->paragraph(),
        ];
    }
}