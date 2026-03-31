<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiposMovimientoInventarioSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedTable('tipos_movimiento_inventario', [
            'compra_entrada',
            'venta_salida',
            'ajuste_entrada',
            'ajuste_salida',
            'prestamo_entregado',
            'prestamo_recibido',
            'devolucion',
            'merma',
            'anulacion_venta',
        ]);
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
