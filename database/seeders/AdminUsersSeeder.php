<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin TecNova',
                'email' => 'superadmin@tecnova.com',
                'telefono' => '70000001',
                'descripcion' => 'Usuario inicial con acceso total',
                'activo' => true,
                'password' => 'password123',
                'role' => 'Super Admin',
            ],
            [
                'name' => 'Admin TecNova',
                'email' => 'admin@tecnova.com',
                'telefono' => '70000002',
                'descripcion' => 'Usuario inicial administrativo',
                'activo' => true,
                'password' => 'password123',
                'role' => 'Admin',
            ],
            [
                'name' => 'Vendedor TecNova',
                'email' => 'vendedor@tecnova.com',
                'telefono' => '70000003',
                'descripcion' => 'Usuario inicial comercial',
                'activo' => true,
                'password' => 'password123',
                'role' => 'Vendedor',
            ],
        ];

        foreach ($users as $data) {
            $role = $data['role'];
            unset($data['role']);

            $user = User::query()->updateOrCreate(
                ['email' => $data['email']],
                $data
            );

            $user->syncRoles([$role]);
        }
    }
}
