<?php

namespace Database\Factories;

use App\Models\TipoCambio;
use App\Models\Moneda;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoCambio>
 */
class TipoCambioFactory extends Factory
{
    protected $model = TipoCambio::class;

    public function definition(): array
    {
        return [
            'fecha' => fake()->date(),
            'moneda_origen_id' => Moneda::factory(),
            'moneda_destino_id' => Moneda::factory(),
            'valor' => fake()->randomFloat(4, 1, 20),
            'observacion' => fake()->optional()->sentence(),
            'registrado_por' => fake()->boolean(70) ? User::factory() : null,
        ];
    }
}