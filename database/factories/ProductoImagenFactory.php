<?php

namespace Database\Factories;

use App\Models\ProductoImagen;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductoImagen>
 */
class ProductoImagenFactory extends Factory
{
    protected $model = ProductoImagen::class;

    public function definition(): array
    {
        return [
            'producto_id' => Producto::factory(),
            'ruta_imagen' => 'productos/' . fake()->uuid() . '.jpg',
            'nombre_archivo' => fake()->boolean(70) ? fake()->lexify('imagen_????.jpg') : null,
            'es_principal' => fake()->boolean(20),
            'orden' => fake()->numberBetween(1, 5),
            'descripcion' => fake()->optional()->sentence(),
        ];
    }
}
