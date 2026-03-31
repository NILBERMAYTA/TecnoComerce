<?php

namespace Database\Factories;

use App\Models\AperturaCaja;
use App\Models\Caja;
use App\Models\User;
use App\Models\EstadoAperturaCaja;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AperturaCaja>
 */
class AperturaCajaFactory extends Factory
{
    protected $model = AperturaCaja::class;

    public function definition(): array
    {
        return [
            'caja_id' => Caja::factory(),
            'usuario_id' => User::factory(),
            'fecha_apertura' => fake()->dateTimeBetween('-1 month', 'now'),
            'monto_inicial_bs' => fake()->randomFloat(2, 100, 2000),
            'fecha_cierre' => fake()->optional()->dateTimeBetween('now', '+1 day'),
            'monto_final_sistema_bs' => fake()->optional()->randomFloat(2, 100, 3000),
            'monto_final_fisico_bs' => fake()->optional()->randomFloat(2, 100, 3000),
            'diferencia_bs' => fake()->optional()->randomFloat(2, -100, 100),
            'estado_apertura_id' => EstadoAperturaCaja::factory(),
            'observacion' => fake()->optional()->paragraph(),
        ];
    }
}