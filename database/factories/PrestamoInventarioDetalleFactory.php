<?php

namespace Database\Factories;

use App\Models\PrestamoInventarioDetalle;
use App\Models\PrestamoInventario;
use App\Models\Producto;
use App\Models\EstadoReposicion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PrestamoInventarioDetalle>
 */
class PrestamoInventarioDetalleFactory extends Factory
{
    protected $model = PrestamoInventarioDetalle::class;

    public function definition(): array
    {
        return [
            'prestamo_id' => PrestamoInventario::factory(),
            'producto_id' => Producto::factory(),
            'cantidad' => fake()->numberBetween(1, 10),
            'costo_referencia_bs' => fake()->optional()->randomFloat(2, 10, 3000),
            'estado_reposicion_id' => EstadoReposicion::factory(),
        ];
    }
}