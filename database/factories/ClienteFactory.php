<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cliente>
 */
class ClienteFactory extends Factory
{
    protected $model = Cliente::class;

    public function definition(): array
    {
        return [
            'nombre_completo' => fake()->name(),
            'documento' => fake()->boolean(70) ? fake()->unique()->numerify('########') : null,
            'telefono' => fake()->optional()->phoneNumber(),
            'email' => fake()->boolean(70) ? fake()->safeEmail() : null,
            'direccion' => fake()->optional()->address(),
            'descripcion' => fake()->optional()->sentence(),
        ];
    }
}
