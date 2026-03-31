<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriasMovimientoCajaSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedTable('categorias_movimiento_caja', ['venta', 'pago_proveedor', 'ajuste', 'otro']);
    }

    private function seedTable(string $table, array $values): void
    {
        $now = now();

        DB::table($table)->upsert(
            array_map(fn (string $nombre) => ['nombre' => $nombre, 'created_at' => $now, 'updated_at' => $now], $values),
            ['nombre'],
            ['updated_at']
        );
    }
}
