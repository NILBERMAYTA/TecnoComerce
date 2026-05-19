<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            AdminUsersSeeder::class,
            TiposProveedorSeeder::class,
            MonedasSeeder::class,
            EstadosCompraSeeder::class,
            EstadosLoteSeeder::class,
            EstadosVentaSeeder::class,
            EstadosComisionSeeder::class,
            EstadosAperturaCajaSeeder::class,
            TiposMovimientoCajaSeeder::class,
            CategoriasMovimientoCajaSeeder::class,
            EstadosCuentaPorPagarSeeder::class,
            TiposPrestamoInventarioSeeder::class,
            TiposTerceroSeeder::class,
            EstadosPrestamoSeeder::class,
            EstadosReposicionSeeder::class,
            TiposMovimientoInventarioSeeder::class,
            TiposAjusteInventarioSeeder::class,
            EstadosConteoInventarioSeeder::class,
            EstadosEquipoSeeder::class,
            MetodosPagoSeeder::class,
            DashboardDemoDataSeeder::class,
        ]);
    }
}
