<?php

namespace Database\Factories;

use App\Models\PagoCuentaPorPagar;
use App\Models\CuentaPorPagar;
use App\Models\MetodoPago;
use App\Models\AperturaCaja;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PagoCuentaPorPagar>
 */
class PagoCuentaPorPagarFactory extends Factory
{
    protected $model = PagoCuentaPorPagar::class;

    public function definition(): array
    {
        return [
            'cuenta_por_pagar_id' => CuentaPorPagar::factory(),
            'fecha_pago' => fake()->dateTimeBetween('-1 month', 'now'),
            'monto_bs' => fake()->randomFloat(2, 10, 3000),
            'metodo_pago_id' => fake()->boolean(80) ? MetodoPago::factory() : null,
            'apertura_caja_id' => fake()->boolean(50) ? AperturaCaja::factory() : null,
            'referencia' => fake()->boolean(70) ? fake()->bothify('PAGO-#####') : null,
            'registrado_por' => User::factory(),
        ];
    }
}
