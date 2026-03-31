<?php

namespace Database\Factories;

use App\Models\PrestamoInventario;
use App\Models\TipoPrestamoInventario;
use App\Models\TipoTercero;
use App\Models\Proveedor;
use App\Models\Cliente;
use App\Models\EstadoPrestamo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PrestamoInventario>
 */
class PrestamoInventarioFactory extends Factory
{
    protected $model = PrestamoInventario::class;

    public function definition(): array
    {
        return [
            'tipo_prestamo_id' => TipoPrestamoInventario::factory(),
            'tipo_tercero_id' => TipoTercero::factory(),
            'proveedor_id' => fake()->boolean(40) ? Proveedor::factory() : null,
            'cliente_id' => fake()->boolean(40) ? Cliente::factory() : null,
            'nombre_tercero' => fake()->optional()->name(),
            'fecha_prestamo' => fake()->dateTimeBetween('-2 months', 'now'),
            'fecha_limite' => fake()->optional()->dateTimeBetween('now', '+1 month'),
            'estado_prestamo_id' => EstadoPrestamo::factory(),
            'observacion' => fake()->optional()->paragraph(),
            'registrado_por' => User::factory(),
        ];
    }
}