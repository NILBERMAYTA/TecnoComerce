<?php

namespace Database\Factories;

use App\Models\Venta;
use App\Models\Cliente;
use App\Models\User;
use App\Models\EstadoVenta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Venta>
 */
class VentaFactory extends Factory
{
    protected $model = Venta::class;

    public function definition(): array
    {
        return [
            'fecha_venta' => fake()->dateTimeBetween('-2 months', 'now'),
            'cliente_id' => fake()->boolean(70) ? Cliente::factory() : null,
            'vendedor_id' => User::factory(),
            'subtotal_bs' => fake()->randomFloat(2, 100, 5000),
            'descuento_bs' => fake()->randomFloat(2, 0, 200),
            'total_bs' => fake()->randomFloat(2, 100, 5000),
            'costo_total_bs' => fake()->randomFloat(2, 50, 4000),
            'ganancia_total_bs' => fake()->randomFloat(2, 10, 1000),
            'estado_venta_id' => EstadoVenta::factory(),
            'observacion' => fake()->optional()->paragraph(),
            'creada_por' => User::factory(),
        ];
    }
}