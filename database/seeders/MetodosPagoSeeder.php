<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetodosPagoSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('metodos_pago')->upsert([
            ['nombre' => 'efectivo', 'activo' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => 'qr', 'activo' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => 'transferencia', 'activo' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => 'tarjeta', 'activo' => true, 'created_at' => $now, 'updated_at' => $now],
        ], ['nombre'], ['activo', 'updated_at']);
    }
}
