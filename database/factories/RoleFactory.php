<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Role>
 */
class RoleFactory extends Factory
{
    protected $model = Role::class;

    public function definition(): array
    {
        $name = fake()->unique()->randomElement(['Super Admin', 'Admin', 'Vendedor']) . ' ' . fake()->unique()->numberBetween(1, 9999);

        return [
            'name' => $name,
            'nombre' => $name,
            'descripcion' => fake()->optional()->sentence(),
            'guard_name' => 'web',
        ];
    }
}
