<?php

namespace Database\Factories;

use App\Models\AuditoriaEvento;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditoriaEvento>
 */
class AuditoriaEventoFactory extends Factory
{
    protected $model = AuditoriaEvento::class;

    public function definition(): array
    {
        return [
            'usuario_id' => fake()->boolean(80) ? User::factory() : null,
            'tabla_afectada' => fake()->randomElement(['productos', 'ventas', 'compras', 'clientes']),
            'registro_id' => fake()->numberBetween(1, 500),
            'accion' => fake()->randomElement(['crear', 'actualizar', 'eliminar']),
            'detalle' => fake()->optional()->paragraph(),
            'fecha_evento' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}