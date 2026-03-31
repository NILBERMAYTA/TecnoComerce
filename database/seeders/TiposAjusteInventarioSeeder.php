<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiposAjusteInventarioSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedTable('tipos_ajuste_inventario', ['sobrante', 'faltante', 'dano', 'robo', 'correccion']);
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
