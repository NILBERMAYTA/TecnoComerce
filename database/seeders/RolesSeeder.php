<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        Role::query()->updateOrCreate(
            ['name' => 'Super Admin', 'guard_name' => 'web'],
            ['nombre' => 'Super Admin', 'descripcion' => 'Acceso total al sistema']
        );

        Role::query()->updateOrCreate(
            ['name' => 'Admin', 'guard_name' => 'web'],
            ['nombre' => 'Admin', 'descripcion' => 'Gestion operativa y supervision']
        );

        Role::query()->updateOrCreate(
            ['name' => 'Vendedor', 'guard_name' => 'web'],
            ['nombre' => 'Vendedor', 'descripcion' => 'Operacion comercial diaria']
        );
    }
}
