<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MonedasSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('monedas')->upsert([
            ['codigo' => 'BOB', 'nombre' => 'Boliviano', 'simbolo' => 'Bs', 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'USD', 'nombre' => 'Dolar estadounidense', 'simbolo' => '$', 'created_at' => $now, 'updated_at' => $now],
        ], ['codigo'], ['nombre', 'simbolo', 'updated_at']);
    }
}
