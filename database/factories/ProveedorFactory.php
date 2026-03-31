<?php

namespace Database\Factories;

use App\Models\Proveedor;
use App\Models\TipoProveedor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Proveedor>
 */
class ProveedorFactory extends Factory
{
    protected $model = Proveedor::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->company(),
            'tipo_proveedor_id' => TipoProveedor::factory(),
            'nit' => fake()->boolean(70) ? fake()->numerify('########') : null,
            'telefono' => fake()->optional()->phoneNumber(),
            'email' => fake()->boolean(70) ? fake()->companyEmail() : null,
            'direccion' => fake()->optional()->address(),
            'contacto' => fake()->optional()->name(),
            'descripcion' => fake()->optional()->sentence(),
            'activo' => true,
        ];
    }
}
