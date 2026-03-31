<?php

namespace Database\Factories;

use App\Models\VentaPago;
use App\Models\Venta;
use App\Models\MetodoPago;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VentaPago>
 */
class VentaPagoFactory extends Factory
{
    protected $model = VentaPago::class;

    public function definition(): array
    {
        return [
            'venta_id' => Venta::factory(),
            'metodo_pago_id' => MetodoPago::factory(),
            'monto_bs' => fake()->randomFloat(2, 50, 5000),
            'referencia' => fake()->boolean(70) ? fake()->bothify('REF-#####') : null,
        ];
    }
}
