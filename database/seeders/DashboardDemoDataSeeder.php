<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DashboardDemoDataSeeder extends Seeder
{
    private const DEMO = 'DASHBOARD_DEMO';

    public function run(): void
    {
        DB::transaction(function () {
            $this->cleanDemoData();
            $this->seedCatalogData();
            $this->seedOperationalData();
        });
    }

    private function cleanDemoData(): void
    {
        $saleIds = DB::table('ventas')->where('observacion', 'like', self::DEMO.'%')->pluck('id');
        $saleDetailIds = DB::table('venta_detalles')->whereIn('venta_id', $saleIds)->pluck('id');
        $purchaseIds = DB::table('compras')->where('observacion', 'like', self::DEMO.'%')->pluck('id');
        $purchaseDetailIds = DB::table('compra_detalles')->whereIn('compra_id', $purchaseIds)->pluck('id');
        $productIds = DB::table('productos')->where('codigo_interno', 'like', 'DASH-%')->pluck('id');
        $providerIds = DB::table('proveedores')->where('descripcion', self::DEMO)->pluck('id');
        $clientIds = DB::table('clientes')->where('descripcion', self::DEMO)->pluck('id');
        $registerIds = DB::table('aperturas_caja')->where('observacion', 'like', self::DEMO.'%')->pluck('id');

        DB::table('comisiones_vendedores')->whereIn('venta_detalle_id', $saleDetailIds)->delete();
        DB::table('venta_pagos')->whereIn('venta_id', $saleIds)->delete();
        DB::table('movimientos_caja')->where('descripcion', 'like', self::DEMO.'%')->delete();
        DB::table('venta_detalles')->whereIn('venta_id', $saleIds)->delete();
        DB::table('ventas')->whereIn('id', $saleIds)->delete();

        DB::table('cuentas_por_pagar')->where('observacion', 'like', self::DEMO.'%')->delete();
        DB::table('lotes_inventario')->whereIn('compra_detalle_id', $purchaseDetailIds)->delete();
        DB::table('compra_detalles')->whereIn('compra_id', $purchaseIds)->delete();
        DB::table('compras')->whereIn('id', $purchaseIds)->delete();

        DB::table('aperturas_caja')->whereIn('id', $registerIds)->delete();
        DB::table('cajas')->where('descripcion', self::DEMO)->delete();
        DB::table('productos')->whereIn('id', $productIds)->delete();
        DB::table('proveedores')->whereIn('id', $providerIds)->delete();
        DB::table('clientes')->whereIn('id', $clientIds)->delete();
        DB::table('reglas_comision')->where('nombre', 'like', 'Demo dashboard%')->delete();
        DB::table('marcas')->where('descripcion', self::DEMO)->delete();
        DB::table('categorias_producto')->where('descripcion', self::DEMO)->delete();
        DB::table('tipos_cambio')->where('observacion', self::DEMO)->delete();
    }

    private function seedCatalogData(): void
    {
        $now = now();

        foreach (['Demo Celulares', 'Demo Accesorios', 'Demo Audio', 'Demo Computacion', 'Demo Smart Home', 'Demo Repuestos'] as $name) {
            DB::table('categorias_producto')->updateOrInsert(
                ['nombre' => $name],
                ['descripcion' => self::DEMO, 'created_at' => $now, 'updated_at' => $now]
            );
        }

        foreach (['Demo Samsung', 'Demo Xiaomi', 'Demo Apple', 'Demo Motorola', 'Demo Lenovo', 'Demo HP', 'Demo Sony', 'Demo Tecno'] as $name) {
            DB::table('marcas')->updateOrInsert(
                ['nombre' => $name],
                ['descripcion' => self::DEMO, 'created_at' => $now, 'updated_at' => $now]
            );
        }

        $typeId = $this->id('tipos_proveedor', 'nombre', 'normal');
        foreach (range(1, 12) as $index) {
            DB::table('proveedores')->updateOrInsert(
                ['nombre' => sprintf('Demo Proveedor %02d', $index)],
                [
                    'tipo_proveedor_id' => $typeId,
                    'nit' => '90010'.$index,
                    'telefono' => '7100'.str_pad((string) $index, 4, '0', STR_PAD_LEFT),
                    'email' => sprintf('proveedor%02d@demo.test', $index),
                    'direccion' => 'Zona comercial '.$index,
                    'contacto' => 'Contacto '.$index,
                    'descripcion' => self::DEMO,
                    'activo' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        foreach (range(1, 25) as $index) {
            DB::table('clientes')->updateOrInsert(
                ['documento' => 'DASH-CI-'.str_pad((string) $index, 4, '0', STR_PAD_LEFT)],
                [
                    'nombre_completo' => sprintf('Cliente Demo %02d', $index),
                    'telefono' => '7200'.str_pad((string) $index, 4, '0', STR_PAD_LEFT),
                    'email' => sprintf('cliente%02d@demo.test', $index),
                    'direccion' => 'Direccion demo '.$index,
                    'descripcion' => self::DEMO,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $categories = DB::table('categorias_producto')->where('descripcion', self::DEMO)->pluck('id')->values();
        $brands = DB::table('marcas')->where('descripcion', self::DEMO)->pluck('id')->values();
        $names = [
            'Galaxy A35 5G', 'Redmi Note 13', 'iPhone 13 Reacondicionado', 'Moto G84', 'Tecno Spark 20',
            'Cable USB-C 2m', 'Cargador Rapido 33W', 'Funda Antigolpe', 'Vidrio Templado', 'Power Bank 20000',
            'Audifonos Bluetooth', 'Parlante Portatil', 'Mouse Inalambrico', 'Teclado Mecanico', 'Laptop ThinkPad',
            'Laptop HP 14', 'Camara WiFi', 'Foco Inteligente', 'Router Mesh', 'Memoria MicroSD 128GB',
            'Pantalla Samsung A12', 'Bateria Xiaomi', 'Modulo Carga Tipo C', 'Flex Power iPhone', 'Auricular Interno',
            'Galaxy S23 FE', 'Redmi Pad SE', 'Apple Watch SE', 'Monitor 24 pulgadas', 'SSD 1TB NVMe',
        ];

        foreach ($names as $index => $name) {
            $requiresSerial = $index < 5 || in_array($index, [14, 15, 25, 26, 27, 28, 29], true);
            DB::table('productos')->updateOrInsert(
                ['codigo_interno' => 'DASH-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT)],
                [
                    'codigo_barras' => '77990000'.str_pad((string) ($index + 1), 5, '0', STR_PAD_LEFT),
                    'nombre' => $name,
                    'descripcion' => 'Producto demo para graficos del dashboard',
                    'categoria_id' => $categories[$index % $categories->count()],
                    'marca_id' => $brands[$index % $brands->count()],
                    'color' => ['Negro', 'Azul', 'Blanco', 'Grafito', 'Rojo'][$index % 5],
                    'stock_minimo' => 4 + ($index % 9),
                    'requiere_serial' => $requiresSerial,
                    'requiere_imei' => $index < 5 || $index === 25,
                    'activo' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $bobId = $this->id('monedas', 'codigo', 'BOB');
        $usdId = $this->id('monedas', 'codigo', 'USD');
        foreach (range(0, 5) as $monthsAgo) {
            $date = $now->copy()->subMonthsNoOverflow($monthsAgo)->startOfMonth()->toDateString();
            DB::table('tipos_cambio')->updateOrInsert(
                ['fecha' => $date, 'moneda_origen_id' => $usdId, 'moneda_destino_id' => $bobId],
                ['valor' => 6.96, 'observacion' => self::DEMO, 'created_at' => $now, 'updated_at' => $now]
            );
        }

        foreach ([[0, 999, 3.5], [1000, 4999, 5.0], [5000, null, 7.5]] as $index => $rule) {
            DB::table('reglas_comision')->insert([
                'nombre' => 'Demo dashboard tramo '.($index + 1),
                'ganancia_min_bs' => $rule[0],
                'ganancia_max_bs' => $rule[1],
                'porcentaje' => $rule[2],
                'vigencia_desde' => $now->copy()->subYear()->toDateString(),
                'vigencia_hasta' => null,
                'activa' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function seedOperationalData(): void
    {
        $now = now();
        $user = User::query()->where('email', 'vendedor@tecnova.com')->first()
            ?? User::query()->firstOrFail();

        $ids = $this->lookupIds();

        DB::table('cajas')->insert([
            'nombre' => 'Caja Demo Dashboard',
            'descripcion' => self::DEMO,
            'activa' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $cashBoxId = (int) DB::getPdo()->lastInsertId();
        DB::table('aperturas_caja')->insert([
            'caja_id' => $cashBoxId,
            'usuario_id' => $user->id,
            'fecha_apertura' => $now->copy()->startOfDay(),
            'monto_inicial_bs' => 1500,
            'fecha_cierre' => null,
            'monto_final_sistema_bs' => null,
            'monto_final_fisico_bs' => null,
            'diferencia_bs' => null,
            'estado_apertura_id' => $ids['estado_apertura_abierta'],
            'observacion' => self::DEMO.' caja abierta',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $aperturaId = (int) DB::getPdo()->lastInsertId();

        $products = DB::table('productos')->where('codigo_interno', 'like', 'DASH-%')->orderBy('id')->get();
        $providers = DB::table('proveedores')->where('descripcion', self::DEMO)->orderBy('id')->get();
        $clients = DB::table('clientes')->where('descripcion', self::DEMO)->orderBy('id')->get();

        $this->createPurchasesAndInventory($products, $providers, $ids, $user->id, $now);
        $this->createSales($products, $clients, $ids, $user->id, $aperturaId, $now);
        $this->createPayables($providers, $ids, $now);
        $this->createCashExpenses($ids, $user->id, $aperturaId, $now);
    }

    private function createPurchasesAndInventory($products, $providers, array $ids, int $userId, CarbonInterface $now): void
    {
        foreach (range(0, 23) as $index) {
            $product = $products[$index % $products->count()];
            $provider = $providers[$index % $providers->count()];
            $date = $now->copy()->subDays(($index * 7) % 165)->setTime(10 + ($index % 6), 15);
            $quantity = 8 + (($index * 3) % 24);
            $cost = 35 + (($index * 47) % 1800);
            $subtotal = $quantity * $cost;
            $discount = $index % 5 === 0 ? round($subtotal * 0.03, 2) : 0;
            $total = $subtotal - $discount;

            DB::table('compras')->insert([
                'proveedor_id' => $provider->id,
                'fecha_compra' => $date,
                'nro_documento' => 'DASH-COMP-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'moneda_id' => $ids['bob'],
                'tipo_cambio_id' => null,
                'subtotal_original' => $subtotal,
                'subtotal_bs' => $subtotal,
                'descuento_bs' => $discount,
                'total_bs' => $total,
                'estado_compra_id' => [$ids['compra_pagado'], $ids['compra_parcial'], $ids['compra_pendiente']][$index % 3],
                'observacion' => self::DEMO.' compra inventario',
                'registrado_por' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $purchaseId = (int) DB::getPdo()->lastInsertId();

            DB::table('compra_detalles')->insert([
                'compra_id' => $purchaseId,
                'producto_id' => $product->id,
                'cantidad' => $quantity,
                'costo_unitario_original' => $cost,
                'moneda_id' => $ids['bob'],
                'tipo_cambio_aplicado' => 1,
                'costo_unitario_bs' => $cost,
                'subtotal_bs' => $subtotal,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $detailId = (int) DB::getPdo()->lastInsertId();

            $available = $index % 7 === 0 ? max(0, ($index % 3)) : max(1, $quantity - (($index * 2) % 9));
            DB::table('lotes_inventario')->insert([
                'producto_id' => $product->id,
                'compra_detalle_id' => $detailId,
                'proveedor_id' => $provider->id,
                'fecha_ingreso' => $date,
                'cantidad_inicial' => $quantity,
                'cantidad_disponible' => $available,
                'costo_unitario_bs' => $cost,
                'moneda_origen_id' => $ids['bob'],
                'costo_unitario_origen' => $cost,
                'tipo_cambio_aplicado' => 1,
                'estado_lote_id' => $available > 0 ? $ids['lote_activo'] : $ids['lote_agotado'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function createSales($products, $clients, array $ids, int $userId, int $aperturaId, CarbonInterface $now): void
    {
        $rules = DB::table('reglas_comision')->where('nombre', 'like', 'Demo dashboard%')->orderBy('ganancia_min_bs')->get();

        foreach (range(0, 59) as $index) {
            $product = $products[($index * 3) % $products->count()];
            $client = $clients[$index % $clients->count()];
            $daysAgo = $index < 28 ? $index % 14 : 14 + (($index * 4) % 150);
            $date = $now->copy()->subDays($daysAgo)->setTime(9 + ($index % 9), ($index * 7) % 60);
            $quantity = 1 + ($index % 4);
            $cost = 45 + (($index * 43) % 1700);
            $price = round($cost * (1.22 + (($index % 5) * 0.06)), 2);
            $subtotal = $quantity * $price;
            $discount = $index % 9 === 0 ? round($subtotal * 0.04, 2) : 0;
            $total = $subtotal - $discount;
            $costTotal = $quantity * $cost;
            $profit = $total - $costTotal;

            DB::table('ventas')->insert([
                'fecha_venta' => $date,
                'cliente_id' => $client->id,
                'vendedor_id' => $userId,
                'subtotal_bs' => $subtotal,
                'descuento_bs' => $discount,
                'total_bs' => $total,
                'costo_total_bs' => $costTotal,
                'ganancia_total_bs' => $profit,
                'estado_venta_id' => $index % 17 === 0 ? $ids['venta_anulada'] : $ids['venta_confirmada'],
                'observacion' => self::DEMO.' venta dashboard',
                'creada_por' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $saleId = (int) DB::getPdo()->lastInsertId();

            DB::table('venta_detalles')->insert([
                'venta_id' => $saleId,
                'producto_id' => $product->id,
                'cantidad' => $quantity,
                'precio_unitario_bs' => $price,
                'subtotal_bs' => $subtotal,
                'costo_total_bs' => $costTotal,
                'ganancia_bruta_bs' => $profit,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $detailId = (int) DB::getPdo()->lastInsertId();

            DB::table('venta_pagos')->insert([
                'venta_id' => $saleId,
                'metodo_pago_id' => [$ids['pago_efectivo'], $ids['pago_qr'], $ids['pago_transferencia'], $ids['pago_tarjeta']][$index % 4],
                'monto_bs' => $total,
                'referencia' => 'DASH-PAGO-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if ($index % 17 !== 0) {
                DB::table('movimientos_caja')->insert([
                    'apertura_caja_id' => $aperturaId,
                    'fecha_movimiento' => $date,
                    'tipo_movimiento_caja_id' => $ids['mov_ingreso'],
                    'categoria_movimiento_caja_id' => $ids['cat_venta'],
                    'referencia_tipo' => 'venta',
                    'referencia_id' => $saleId,
                    'monto_bs' => $total,
                    'descripcion' => self::DEMO.' ingreso por venta',
                    'registrado_por' => $userId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $rule = $rules->first(fn ($item) => $profit >= (float) $item->ganancia_min_bs
                && ($item->ganancia_max_bs === null || $profit <= (float) $item->ganancia_max_bs));
            $percentage = (float) ($rule?->porcentaje ?? 3.5);

            DB::table('comisiones_vendedores')->insert([
                'venta_detalle_id' => $detailId,
                'vendedor_id' => $userId,
                'regla_comision_id' => $rule?->id,
                'ganancia_base_bs' => $profit,
                'porcentaje_aplicado' => $percentage,
                'monto_comision_bs' => round($profit * ($percentage / 100), 2),
                'estado_comision_id' => $index % 4 === 0 ? $ids['comision_pagado'] : $ids['comision_pendiente'],
                'fecha_calculo' => $date->copy()->addMinutes(10),
                'fecha_pago' => $index % 4 === 0 ? $date->copy()->addDays(2) : null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function createPayables($providers, array $ids, CarbonInterface $now): void
    {
        foreach (range(0, 17) as $index) {
            $total = 900 + (($index * 335) % 7200);
            $paid = $index % 3 === 0 ? round($total * 0.35, 2) : 0;
            $balance = $total - $paid;
            $dueDate = $now->copy()->addDays(($index % 6) - 3 + ($index * 2))->toDateString();

            DB::table('cuentas_por_pagar')->insert([
                'proveedor_id' => $providers[$index % $providers->count()]->id,
                'compra_id' => null,
                'fecha_origen' => $now->copy()->subDays(35 - $index),
                'monto_total_bs' => $total,
                'saldo_bs' => $balance,
                'fecha_vencimiento' => $dueDate,
                'estado_cuenta_por_pagar_id' => $balance < $total ? $ids['cxp_parcial'] : ($dueDate < $now->toDateString() ? $ids['cxp_vencido'] : $ids['cxp_pendiente']),
                'observacion' => self::DEMO.' cuenta por pagar',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function createCashExpenses(array $ids, int $userId, int $aperturaId, CarbonInterface $now): void
    {
        foreach (range(0, 15) as $index) {
            DB::table('movimientos_caja')->insert([
                'apertura_caja_id' => $aperturaId,
                'fecha_movimiento' => $now->copy()->subDays($index % 20)->setTime(16, ($index * 4) % 60),
                'tipo_movimiento_caja_id' => $ids['mov_egreso'],
                'categoria_movimiento_caja_id' => $index % 2 === 0 ? $ids['cat_pago_proveedor'] : $ids['cat_otro'],
                'referencia_tipo' => $index % 2 === 0 ? 'pago_proveedor' : 'gasto_operativo',
                'referencia_id' => null,
                'monto_bs' => 120 + (($index * 93) % 980),
                'descripcion' => self::DEMO.' egreso operativo',
                'registrado_por' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function lookupIds(): array
    {
        return [
            'bob' => $this->id('monedas', 'codigo', 'BOB'),
            'venta_confirmada' => $this->id('estados_venta', 'nombre', 'confirmada'),
            'venta_anulada' => $this->id('estados_venta', 'nombre', 'anulada'),
            'compra_pendiente' => $this->id('estados_compra', 'nombre', 'pendiente'),
            'compra_parcial' => $this->id('estados_compra', 'nombre', 'parcial'),
            'compra_pagado' => $this->id('estados_compra', 'nombre', 'pagado'),
            'lote_activo' => $this->id('estados_lote', 'nombre', 'activo'),
            'lote_agotado' => $this->id('estados_lote', 'nombre', 'agotado'),
            'comision_pendiente' => $this->id('estados_comision', 'nombre', 'pendiente'),
            'comision_pagado' => $this->id('estados_comision', 'nombre', 'pagado'),
            'estado_apertura_abierta' => $this->id('estados_apertura_caja', 'nombre', 'abierta'),
            'mov_ingreso' => $this->id('tipos_movimiento_caja', 'nombre', 'ingreso'),
            'mov_egreso' => $this->id('tipos_movimiento_caja', 'nombre', 'egreso'),
            'cat_venta' => $this->id('categorias_movimiento_caja', 'nombre', 'venta'),
            'cat_pago_proveedor' => $this->id('categorias_movimiento_caja', 'nombre', 'pago_proveedor'),
            'cat_otro' => $this->id('categorias_movimiento_caja', 'nombre', 'otro'),
            'cxp_pendiente' => $this->id('estados_cuenta_por_pagar', 'nombre', 'pendiente'),
            'cxp_parcial' => $this->id('estados_cuenta_por_pagar', 'nombre', 'parcial'),
            'cxp_vencido' => $this->id('estados_cuenta_por_pagar', 'nombre', 'vencido'),
            'pago_efectivo' => $this->id('metodos_pago', 'nombre', 'efectivo'),
            'pago_qr' => $this->id('metodos_pago', 'nombre', 'qr'),
            'pago_transferencia' => $this->id('metodos_pago', 'nombre', 'transferencia'),
            'pago_tarjeta' => $this->id('metodos_pago', 'nombre', 'tarjeta'),
        ];
    }

    private function id(string $table, string $column, string $value): int
    {
        return (int) DB::table($table)->where($column, $value)->value('id');
    }
}
