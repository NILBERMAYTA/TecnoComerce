<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstadosCuentaPorPagarSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedTable('estados_cuenta_por_pagar', ['pendiente', 'parcial', 'pagado', 'vencido']);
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
