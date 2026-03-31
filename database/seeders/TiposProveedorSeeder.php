<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiposProveedorSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('tipos_proveedor')->upsert([
            ['nombre' => 'normal', 'descripcion' => 'Proveedor tradicional', 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => 'consignacion', 'descripcion' => 'Proveedor en consignacion', 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => 'mixto', 'descripcion' => 'Proveedor mixto', 'created_at' => $now, 'updated_at' => $now],
        ], ['nombre'], ['descripcion', 'updated_at']);
    }
}
