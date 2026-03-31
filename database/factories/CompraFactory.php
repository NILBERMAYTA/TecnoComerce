<?php

namespace Database\Factories;

use App\Models\Compra;
use App\Models\Proveedor;
use App\Models\Moneda;
use App\Models\TipoCambio;
use App\Models\EstadoCompra;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Compra>
 */
class CompraFactory extends Factory
{
    protected $model = Compra::class;

    public function definition(): array
    {
        return [
            'proveedor_id' => Proveedor::factory(),
            'fecha_compra' => fake()->dateTimeBetween('-3 months', 'now'),
            'nro_documento' => fake()->boolean(70) ? fake()->bothify('COMP-#####') : null,
            'moneda_id' => Moneda::factory(),
            'tipo_cambio_id' => fake()->boolean(50) ? TipoCambio::factory() : null,
            'subtotal_original' => fake()->randomFloat(2, 100, 5000),
            'subtotal_bs' => fake()->randomFloat(2, 100, 5000),
            'descuento_bs' => fake()->randomFloat(2, 0, 200),
            'total_bs' => fake()->randomFloat(2, 100, 5000),
            'estado_compra_id' => EstadoCompra::factory(),
            'observacion' => fake()->optional()->paragraph(),
            'registrado_por' => User::factory(),
        ];
    }
}
