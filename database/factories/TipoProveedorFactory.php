<?php

namespace Database\Factories;

use App\Models\TipoProveedor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoProveedor>
 */
class TipoProveedorFactory extends Factory
{
    protected $model = TipoProveedor::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->lexify('tipo_????'),
            'descripcion' => fake()->optional()->sentence(),
        ];
    }
}