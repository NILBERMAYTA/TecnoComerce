<?php

namespace Database\Factories;

use App\Models\ComisionVendedor;
use App\Models\VentaDetalle;
use App\Models\User;
use App\Models\ReglaComision;
use App\Models\EstadoComision;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ComisionVendedor>
 */
class ComisionVendedorFactory extends Factory
{
    protected $model = ComisionVendedor::class;

    public function definition(): array
    {
        return [
            'venta_detalle_id' => VentaDetalle::factory(),
            'vendedor_id' => User::factory(),
            'regla_comision_id' => fake()->boolean(70) ? ReglaComision::factory() : null,
            'ganancia_base_bs' => fake()->randomFloat(2, 10, 2000),
            'porcentaje_aplicado' => fake()->randomFloat(2, 1, 25),
            'monto_comision_bs' => fake()->randomFloat(2, 1, 500),
            'estado_comision_id' => EstadoComision::factory(),
            'fecha_calculo' => fake()->dateTimeBetween('-1 month', 'now'),
            'fecha_pago' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}