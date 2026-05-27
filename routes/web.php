<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserThemePreferenceController;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::view('/perfil', 'system.perfil')->name('perfil');
    Route::get('/mi-configuracion', [UserThemePreferenceController::class, 'edit'])->name('usuario.configuracion');
    Route::put('/mi-configuracion', [UserThemePreferenceController::class, 'update'])->name('usuario.configuracion.update');

    Route::middleware('role:Super Admin')->group(function () {
        Route::view('/usuarios', 'system.usuarios')->name('usuarios.index');
        Route::view('/usuarios/crear', 'system.usuarios-create')->name('usuarios.create');
        Route::get('/usuarios/{user}/editar', fn (User $user) => view('system.usuarios-edit', [
            'user' => $user,
        ]))->name('usuarios.edit');
        Route::view('/roles-permisos', 'system.roles')->name('roles.index');
    });

    Route::middleware('permission:productos.ver')->group(function () {
        Route::view('/productos', 'system.productos')->name('productos.index');
    });

    Route::middleware('permission:productos.crear')->group(function () {
        Route::view('/productos/crear', 'system.productos-create')->name('productos.create');
    });

    Route::middleware('permission:productos.editar')->group(function () {
        Route::get('/productos/{producto}/editar', fn (Producto $producto) => view('system.productos-edit', [
            'producto' => $producto,
        ]))->name('productos.edit');
    });

    Route::middleware('permission:compras.ver')->group(function () {
        Route::view('/compras', 'system.compras')->name('compras.index');
        Route::view('/cuentas-por-pagar', 'system.cuentas-por-pagar')->name('cuentas-por-pagar.index');
    });

    Route::middleware('permission:proveedores.ver')->group(function () {
        Route::view('/proveedores', 'system.proveedores')->name('proveedores.index');
    });

    Route::middleware('permission:inventario.ver')->group(function () {
        Route::view('/inventario', 'system.inventario')->name('inventario.index');
        Route::view('/prestamos-inventario', 'system.prestamos-inventario')->name('prestamos-inventario.index');
    });

    Route::middleware('permission:clientes.ver')->group(function () {
        Route::view('/clientes', 'system.clientes')->name('clientes.index');
    });

    Route::middleware('permission:ventas.ver')->group(function () {
        Route::view('/ventas', 'system.ventas')->name('ventas.index');
    });

    Route::middleware('permission:celulares.ver')->group(function () {
        Route::view('/celulares', 'system.celulares')->name('celulares.index');
    });

    Route::middleware('permission:caja.movimientos.ver')->group(function () {
        Route::view('/caja', 'system.caja')->name('caja.index');
    });

    Route::middleware('permission:reportes.ver')->group(function () {
        Route::view('/comisiones', 'system.comisiones')->name('comisiones.index');
        Route::view('/reportes', 'system.reportes')->name('reportes.index');
        Route::view('/auditoria', 'system.auditoria')->name('auditoria.index');
    });

    Route::middleware('permission:configuracion.gestionar')->group(function () {
        Route::view('/reglas-comision', 'system.reglas-comision')->name('reglas-comision.index');
        Route::view('/configuracion', 'system.configuracion')->name('configuracion.index');

        Route::view('/configuracion/categorias-producto', 'system.catalogo', [
            'title' => 'Categorias de producto',
            'subtitle' => 'CRUD base para clasificar productos antes de compras y ventas.',
            'catalog' => 'categorias-producto',
        ])->name('configuracion.categorias-producto.index');

        Route::view('/configuracion/marcas', 'system.catalogo', [
            'title' => 'Marcas',
            'subtitle' => 'CRUD base para vincular fabricante o linea comercial a cada producto.',
            'catalog' => 'marcas',
        ])->name('configuracion.marcas.index');

        Route::view('/configuracion/metodos-pago', 'system.catalogo', [
            'title' => 'Metodos de pago',
            'subtitle' => 'CRUD base para ventas, caja y pagos operativos del sistema.',
            'catalog' => 'metodos-pago',
        ])->name('configuracion.metodos-pago.index');

        Route::view('/configuracion/tipos-proveedor', 'system.catalogo', [
            'title' => 'Tipos de proveedor',
            'subtitle' => 'CRUD base para clasificar proveedores y compras por modalidad.',
            'catalog' => 'tipos-proveedor',
        ])->name('configuracion.tipos-proveedor.index');

        Route::view('/configuracion/monedas', 'system.catalogo', [
            'title' => 'Monedas',
            'subtitle' => 'CRUD base para tipos de cambio, compras y reportes monetarios.',
            'catalog' => 'monedas',
        ])->name('configuracion.monedas.index');
    });
});
