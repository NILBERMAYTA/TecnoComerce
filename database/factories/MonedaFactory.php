<?php

namespace Database\Factories;

use App\Models\Moneda;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Moneda>
 */
class MonedaFactory extends Factory
{
    protected $model = Moneda::class;

    public function definition(): array
    {
        return [
            'codigo' => fake()->unique()->bothify('??#'),
            'nombre' => fake()->unique()->currencyCode(),
            'simbolo' => fake()->optional()->randomElement(['Bs', '$', 'EUR']),
        ];
    }
}