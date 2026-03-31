<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'usuarios.ver','usuarios.crear','usuarios.editar','usuarios.eliminar','roles.asignar',
            'productos.ver','productos.crear','productos.editar','productos.eliminar',
            'compras.ver','compras.crear','compras.editar','compras.eliminar',
            'inventario.ver','inventario.ajustar','inventario.contar',
            'proveedores.ver','proveedores.crear','proveedores.editar',
            'clientes.ver','clientes.crear','clientes.editar',
            'ventas.ver','ventas.crear','ventas.anular',
            'celulares.ver','celulares.registrar','celulares.vender',
            'caja.abrir','caja.cerrar','caja.movimientos.ver',
            'reportes.ver','configuracion.gestionar',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $superAdmin = Role::query()->updateOrCreate(['name' => 'Super Admin', 'guard_name' => 'web'], ['nombre' => 'Super Admin', 'descripcion' => 'Acceso total al sistema']);
        $admin = Role::query()->updateOrCreate(['name' => 'Admin', 'guard_name' => 'web'], ['nombre' => 'Admin', 'descripcion' => 'Gestion operativa y supervision']);
        $vendedor = Role::query()->updateOrCreate(['name' => 'Vendedor', 'guard_name' => 'web'], ['nombre' => 'Vendedor', 'descripcion' => 'Operacion comercial diaria']);

        $superAdmin->syncPermissions(Permission::all());
        $admin->syncPermissions(['productos.ver','productos.crear','productos.editar','compras.ver','compras.crear','inventario.ver','inventario.ajustar','inventario.contar','proveedores.ver','proveedores.crear','proveedores.editar','clientes.ver','clientes.crear','clientes.editar','ventas.ver','celulares.ver','celulares.registrar','reportes.ver']);
        $vendedor->syncPermissions(['ventas.ver','ventas.crear','clientes.ver','clientes.crear','inventario.ver','celulares.ver','celulares.vender','caja.abrir','caja.cerrar','caja.movimientos.ver']);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
