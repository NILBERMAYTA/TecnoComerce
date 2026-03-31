<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\CategoriaProducto;
use App\Models\Marca;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        return [
            'codigo_interno' => fake()->unique()->bothify('PROD-#####'),
            'codigo_barras' => fake()->boolean(70) ? fake()->unique()->ean13() : null,
            'nombre' => fake()->words(3, true),
            'descripcion' => fake()->optional()->paragraph(),
            'categoria_id' => CategoriaProducto::factory(),
            'marca_id' => fake()->boolean(80) ? Marca::factory() : null,
            'color' => fake()->optional()->safeColorName(),
            'stock_minimo' => fake()->numberBetween(0, 20),
            'requiere_serial' => fake()->boolean(30),
            'requiere_imei' => fake()->boolean(20),
            'activo' => true,
        ];
    }
}
