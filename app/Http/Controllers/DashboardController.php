<?php

namespace App\Http\Controllers;

use App\Models\AperturaCaja;
use App\Models\Cliente;
use App\Models\ComisionVendedor;
use App\Models\Compra;
use App\Models\CuentaPorPagar;
use App\Models\LoteInventario;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\User;
use App\Models\Venta;
use Carbon\CarbonInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const MONTH_LABELS = [
        1 => 'Ene',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Abr',
        5 => 'May',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Ago',
        9 => 'Sep',
        10 => 'Oct',
        11 => 'Nov',
        12 => 'Dic',
    ];

    public function __invoke(): View
    {
        $now = now();
        $today = $now->copy()->toDateString();
        $monthStart = $now->copy()->startOfMonth();
        $previousMonth = $now->copy()->subMonthNoOverflow();
        $previousMonthStart = $previousMonth->copy()->startOfMonth();
        $previousMonthEnd = $previousMonth->copy()->endOfMonth();
        $last30Start = $now->copy()->subDays(29)->startOfDay();
        $last14Start = $now->copy()->subDays(13)->startOfDay();
        $sixMonthsStart = $now->copy()->subMonthsNoOverflow(5)->startOfMonth();

        $currentSales = $this->salesTotals($monthStart, $now);
        $previousSales = $this->salesTotals($previousMonthStart, $previousMonthEnd);
        $currentPurchases = $this->purchaseTotals($monthStart, $now);
        $previousPurchases = $this->purchaseTotals($previousMonthStart, $previousMonthEnd);
        $inventory = $this->inventorySummary();
        $cashFlow = $this->cashFlow($monthStart, $now);
        $payables = $this->payablesSummary($today);
        $pendingCommissions = $this->pendingCommissions();
        $grossMargin = $currentSales['total'] > 0
            ? round(($currentSales['profit'] / $currentSales['total']) * 100, 1)
            : 0.0;

        $lowStockProducts = $this->lowStockProducts();
        $lowStockCount = $this->lowStockCount();

        return view('dashboard', [
            'period' => [
                'label' => $monthStart->format('d/m/Y').' - '.$now->format('d/m/Y'),
                'last30' => $last30Start->format('d/m/Y').' - '.$now->format('d/m/Y'),
            ],
            'cards' => [
                [
                    'label' => 'Ingresos del mes',
                    'value' => $currentSales['total'],
                    'format' => 'money',
                    'detail' => $currentSales['count'].' ventas confirmadas',
                    'accent' => 'primary',
                    'trend' => $this->trend($currentSales['total'], $previousSales['total']),
                ],
                [
                    'label' => 'Ganancia bruta',
                    'value' => $currentSales['profit'],
                    'format' => 'money',
                    'detail' => 'Margen bruto '.number_format($grossMargin, 1).'%',
                    'accent' => 'success',
                    'trend' => $this->trend($currentSales['profit'], $previousSales['profit']),
                ],
                [
                    'label' => 'Valor de inventario',
                    'value' => $inventory['value'],
                    'format' => 'money',
                    'detail' => number_format($inventory['units']).' unidades disponibles',
                    'accent' => 'secondary',
                    'trend' => null,
                ],
                [
                    'label' => 'Cuentas por pagar',
                    'value' => $payables['balance'],
                    'format' => 'money',
                    'detail' => $payables['overdue_count'].' vencidas',
                    'accent' => 'warning',
                    'trend' => null,
                ],
                [
                    'label' => 'Compras del mes',
                    'value' => $currentPurchases['total'],
                    'format' => 'money',
                    'detail' => $currentPurchases['count'].' compras registradas',
                    'accent' => 'accent',
                    'trend' => $this->trend($currentPurchases['total'], $previousPurchases['total']),
                ],
                [
                    'label' => 'Flujo de caja',
                    'value' => $cashFlow['net'],
                    'format' => 'money',
                    'detail' => 'Ingresos '.number_format($cashFlow['income'], 2).' / egresos '.number_format($cashFlow['expense'], 2),
                    'accent' => $cashFlow['net'] >= 0 ? 'success' : 'error',
                    'trend' => null,
                ],
                [
                    'label' => 'Stock critico',
                    'value' => $lowStockCount,
                    'format' => 'number',
                    'detail' => 'Productos en o bajo minimo',
                    'accent' => 'error',
                    'trend' => null,
                ],
                [
                    'label' => 'Comisiones pendientes',
                    'value' => $pendingCommissions,
                    'format' => 'money',
                    'detail' => 'Por liquidar a vendedores',
                    'accent' => 'neutral',
                    'trend' => null,
                ],
            ],
            'meta' => [
                'active_products' => Producto::query()->where('activo', true)->count(),
                'products_without_image' => Producto::query()->whereDoesntHave('imagenPrincipal')->count(),
                'active_suppliers' => Proveedor::query()->where('activo', true)->count(),
                'clients' => Cliente::query()->count(),
                'users' => User::query()->count(),
                'open_registers' => AperturaCaja::query()
                    ->whereHas('estadoApertura', fn (Builder $query) => $query->where('nombre', 'abierta'))
                    ->count(),
                'slow_products' => $this->slowMovingProductsCount($now->copy()->subDays(60)->startOfDay()),
            ],
            'dailySales' => $this->dailySalesSeries($last14Start, $now),
            'monthlySales' => $this->monthlySalesSeries($sixMonthsStart, $now),
            'topProducts' => $this->topProducts($last30Start, $now),
            'topInventoryProducts' => $this->topInventoryProducts(),
            'lowStockProducts' => $lowStockProducts,
            'categoryBreakdown' => $this->categoryBreakdown(),
            'inventoryStatusBreakdown' => $this->inventoryStatusBreakdown(),
            'payables' => $payables,
            'cashFlow' => $cashFlow,
            'recentSales' => $this->recentSales(),
            'recentPurchases' => $this->recentPurchases(),
        ]);
    }

    private function salesTotals(CarbonInterface $from, CarbonInterface $to): array
    {
        $query = $this->confirmedSalesQuery()->whereBetween('fecha_venta', [$from, $to]);

        return [
            'count' => (clone $query)->count(),
            'total' => (float) ((clone $query)->sum('total_bs') ?: 0),
            'cost' => (float) ((clone $query)->sum('costo_total_bs') ?: 0),
            'profit' => (float) ((clone $query)->sum('ganancia_total_bs') ?: 0),
        ];
    }

    private function purchaseTotals(CarbonInterface $from, CarbonInterface $to): array
    {
        $query = Compra::query()->whereBetween('fecha_compra', [$from, $to]);

        return [
            'count' => (clone $query)->count(),
            'total' => (float) ((clone $query)->sum('total_bs') ?: 0),
        ];
    }

    private function inventorySummary(): array
    {
        $row = LoteInventario::query()
            ->selectRaw('COALESCE(SUM(cantidad_disponible), 0) as units')
            ->selectRaw('COALESCE(SUM(cantidad_disponible * costo_unitario_bs), 0) as value')
            ->first();

        return [
            'units' => (int) ($row?->units ?? 0),
            'value' => (float) ($row?->value ?? 0),
        ];
    }

    private function payablesSummary(string $today): array
    {
        $base = CuentaPorPagar::query()->where('saldo_bs', '>', 0);

        return [
            'balance' => (float) ((clone $base)->sum('saldo_bs') ?: 0),
            'overdue' => (float) ((clone $base)->whereDate('fecha_vencimiento', '<', $today)->sum('saldo_bs') ?: 0),
            'overdue_count' => (clone $base)->whereDate('fecha_vencimiento', '<', $today)->count(),
            'due_soon_count' => (clone $base)->whereBetween('fecha_vencimiento', [$today, Carbon::parse($today)->addDays(7)->toDateString()])->count(),
            'by_provider' => DB::table('cuentas_por_pagar')
                ->join('proveedores', 'proveedores.id', '=', 'cuentas_por_pagar.proveedor_id')
                ->select('proveedores.nombre')
                ->selectRaw('COALESCE(SUM(cuentas_por_pagar.saldo_bs), 0) as saldo_bs')
                ->where('cuentas_por_pagar.saldo_bs', '>', 0)
                ->groupBy('proveedores.nombre')
                ->orderByDesc('saldo_bs')
                ->limit(6)
                ->get(),
        ];
    }

    private function cashFlow(CarbonInterface $from, CarbonInterface $to): array
    {
        $rows = DB::table('movimientos_caja')
            ->join('tipos_movimiento_caja', 'tipos_movimiento_caja.id', '=', 'movimientos_caja.tipo_movimiento_caja_id')
            ->select('tipos_movimiento_caja.nombre')
            ->selectRaw('COALESCE(SUM(movimientos_caja.monto_bs), 0) as total_bs')
            ->whereBetween('movimientos_caja.fecha_movimiento', [$from, $to])
            ->groupBy('tipos_movimiento_caja.nombre')
            ->pluck('total_bs', 'nombre');

        $income = (float) ($rows['ingreso'] ?? 0);
        $expense = (float) ($rows['egreso'] ?? 0);

        return [
            'income' => $income,
            'expense' => $expense,
            'net' => round($income - $expense, 2),
        ];
    }

    private function pendingCommissions(): float
    {
        return (float) (ComisionVendedor::query()
            ->whereHas('estadoComision', fn (Builder $query) => $query->where('nombre', 'pendiente'))
            ->sum('monto_comision_bs') ?: 0);
    }

    private function dailySalesSeries(CarbonInterface $from, CarbonInterface $to): array
    {
        $rows = DB::table('ventas')
            ->join('estados_venta', 'estados_venta.id', '=', 'ventas.estado_venta_id')
            ->selectRaw('DATE(ventas.fecha_venta) as fecha')
            ->selectRaw('COUNT(*) as ventas')
            ->selectRaw('COALESCE(SUM(ventas.total_bs), 0) as total_bs')
            ->selectRaw('COALESCE(SUM(ventas.ganancia_total_bs), 0) as ganancia_bs')
            ->where('estados_venta.nombre', 'confirmada')
            ->whereBetween('ventas.fecha_venta', [$from, $to])
            ->groupByRaw('DATE(ventas.fecha_venta)')
            ->orderBy('fecha')
            ->get()
            ->keyBy(fn ($row) => Carbon::parse($row->fecha)->toDateString());

        $series = [];
        $cursor = $from->copy()->startOfDay();

        while ($cursor->lte($to)) {
            $key = $cursor->toDateString();
            $row = $rows->get($key);

            $series[] = [
                'key' => $key,
                'label' => $cursor->format('d/m'),
                'sales' => (float) ($row->total_bs ?? 0),
                'profit' => (float) ($row->ganancia_bs ?? 0),
                'orders' => (int) ($row->ventas ?? 0),
            ];

            $cursor = $cursor->addDay();
        }

        return $series;
    }

    private function monthlySalesSeries(CarbonInterface $from, CarbonInterface $to): array
    {
        $rows = DB::table('ventas')
            ->join('estados_venta', 'estados_venta.id', '=', 'ventas.estado_venta_id')
            ->selectRaw('DATE(ventas.fecha_venta) as fecha')
            ->selectRaw('COALESCE(SUM(ventas.total_bs), 0) as total_bs')
            ->selectRaw('COALESCE(SUM(ventas.ganancia_total_bs), 0) as ganancia_bs')
            ->where('estados_venta.nombre', 'confirmada')
            ->whereBetween('ventas.fecha_venta', [$from, $to])
            ->groupByRaw('DATE(ventas.fecha_venta)')
            ->get();

        $series = [];

        for ($index = 5; $index >= 0; $index--) {
            $month = $to->copy()->subMonthsNoOverflow($index)->startOfMonth();
            $key = $month->format('Y-m');

            $series[$key] = [
                'key' => $key,
                'label' => $this->monthLabel($month),
                'sales' => 0.0,
                'profit' => 0.0,
            ];
        }

        foreach ($rows as $row) {
            $key = Carbon::parse($row->fecha)->format('Y-m');

            if (! isset($series[$key])) {
                continue;
            }

            $series[$key]['sales'] += (float) $row->total_bs;
            $series[$key]['profit'] += (float) $row->ganancia_bs;
        }

        return array_values($series);
    }

    private function topProducts(CarbonInterface $from, CarbonInterface $to)
    {
        return DB::table('venta_detalles')
            ->join('ventas', 'ventas.id', '=', 'venta_detalles.venta_id')
            ->join('estados_venta', 'estados_venta.id', '=', 'ventas.estado_venta_id')
            ->join('productos', 'productos.id', '=', 'venta_detalles.producto_id')
            ->leftJoin('categorias_producto', 'categorias_producto.id', '=', 'productos.categoria_id')
            ->select('productos.id', 'productos.codigo_interno', 'productos.nombre')
            ->selectRaw('COALESCE(categorias_producto.nombre, ?) as categoria', ['Sin categoria'])
            ->selectRaw('SUM(venta_detalles.cantidad) as unidades')
            ->selectRaw('COALESCE(SUM(venta_detalles.subtotal_bs), 0) as total_bs')
            ->selectRaw('COALESCE(SUM(venta_detalles.ganancia_bruta_bs), 0) as ganancia_bs')
            ->where('estados_venta.nombre', 'confirmada')
            ->whereBetween('ventas.fecha_venta', [$from, $to])
            ->groupBy('productos.id', 'productos.codigo_interno', 'productos.nombre', 'categorias_producto.nombre')
            ->orderByDesc('total_bs')
            ->limit(8)
            ->get();
    }

    private function topInventoryProducts()
    {
        return DB::query()
            ->fromSub($this->stockByProductQuery(), 'stock')
            ->where('disponible', '>', 0)
            ->orderByDesc('valor_stock_bs')
            ->limit(6)
            ->get();
    }

    private function lowStockProducts()
    {
        return DB::query()
            ->fromSub($this->stockByProductQuery(), 'stock')
            ->where('stock_minimo', '>', 0)
            ->whereColumn('disponible', '<=', 'stock_minimo')
            ->orderBy('disponible')
            ->orderByDesc('valor_stock_bs')
            ->limit(8)
            ->get();
    }

    private function lowStockCount(): int
    {
        return DB::query()
            ->fromSub($this->stockByProductQuery(), 'stock')
            ->where('stock_minimo', '>', 0)
            ->whereColumn('disponible', '<=', 'stock_minimo')
            ->count();
    }

    private function categoryBreakdown()
    {
        return DB::table('productos')
            ->join('categorias_producto', 'categorias_producto.id', '=', 'productos.categoria_id')
            ->leftJoin('lotes_inventario', 'lotes_inventario.producto_id', '=', 'productos.id')
            ->select('categorias_producto.nombre')
            ->selectRaw('COUNT(DISTINCT productos.id) as productos')
            ->selectRaw('COALESCE(SUM(lotes_inventario.cantidad_disponible), 0) as unidades')
            ->selectRaw('COALESCE(SUM(lotes_inventario.cantidad_disponible * lotes_inventario.costo_unitario_bs), 0) as valor_bs')
            ->where('productos.activo', true)
            ->groupBy('categorias_producto.nombre')
            ->orderByDesc('valor_bs')
            ->limit(6)
            ->get();
    }

    private function inventoryStatusBreakdown()
    {
        return DB::table('lotes_inventario')
            ->join('estados_lote', 'estados_lote.id', '=', 'lotes_inventario.estado_lote_id')
            ->select('estados_lote.nombre')
            ->selectRaw('COALESCE(SUM(lotes_inventario.cantidad_disponible), 0) as unidades')
            ->selectRaw('COALESCE(SUM(lotes_inventario.cantidad_disponible * lotes_inventario.costo_unitario_bs), 0) as valor_bs')
            ->groupBy('estados_lote.nombre')
            ->orderByDesc('unidades')
            ->get();
    }

    private function recentSales()
    {
        return $this->confirmedSalesQuery()
            ->with(['cliente', 'vendedor'])
            ->latest('fecha_venta')
            ->limit(6)
            ->get();
    }

    private function recentPurchases()
    {
        return Compra::query()
            ->with(['proveedor', 'estadoCompra'])
            ->latest('fecha_compra')
            ->limit(6)
            ->get();
    }

    private function slowMovingProductsCount(CarbonInterface $cutoff): int
    {
        return Producto::query()
            ->where('activo', true)
            ->whereNotExists(function (QueryBuilder $query) use ($cutoff) {
                $query->select(DB::raw(1))
                    ->from('venta_detalles')
                    ->join('ventas', 'ventas.id', '=', 'venta_detalles.venta_id')
                    ->join('estados_venta', 'estados_venta.id', '=', 'ventas.estado_venta_id')
                    ->whereColumn('venta_detalles.producto_id', 'productos.id')
                    ->where('ventas.fecha_venta', '>=', $cutoff)
                    ->where('estados_venta.nombre', 'confirmada');
            })
            ->count();
    }

    private function stockByProductQuery(): QueryBuilder
    {
        return DB::table('productos')
            ->leftJoin('categorias_producto', 'categorias_producto.id', '=', 'productos.categoria_id')
            ->leftJoin('marcas', 'marcas.id', '=', 'productos.marca_id')
            ->leftJoin('lotes_inventario', 'lotes_inventario.producto_id', '=', 'productos.id')
            ->select(
                'productos.id',
                'productos.codigo_interno',
                'productos.nombre',
                'productos.stock_minimo',
                'categorias_producto.nombre as categoria',
                'marcas.nombre as marca',
            )
            ->selectRaw('COALESCE(SUM(lotes_inventario.cantidad_disponible), 0) as disponible')
            ->selectRaw('COALESCE(SUM(lotes_inventario.cantidad_disponible * lotes_inventario.costo_unitario_bs), 0) as valor_stock_bs')
            ->selectRaw('COALESCE(AVG(lotes_inventario.costo_unitario_bs), 0) as costo_promedio_bs')
            ->where('productos.activo', true)
            ->groupBy(
                'productos.id',
                'productos.codigo_interno',
                'productos.nombre',
                'productos.stock_minimo',
                'categorias_producto.nombre',
                'marcas.nombre',
            );
    }

    private function confirmedSalesQuery(): Builder
    {
        return Venta::query()
            ->whereHas('estadoVenta', fn (Builder $query) => $query->where('nombre', 'confirmada'));
    }

    private function trend(float $current, float $previous): array
    {
        if ($previous <= 0.0 && $current <= 0.0) {
            return [
                'label' => 'sin variacion',
                'tone' => 'neutral',
            ];
        }

        if ($previous <= 0.0) {
            return [
                'label' => '+100% vs mes anterior',
                'tone' => 'up',
            ];
        }

        $change = (($current - $previous) / abs($previous)) * 100;

        return [
            'label' => ($change >= 0 ? '+' : '').number_format($change, 1).'% vs mes anterior',
            'tone' => $change >= 0 ? 'up' : 'down',
        ];
    }

    private function monthLabel(CarbonInterface $date): string
    {
        return self::MONTH_LABELS[(int) $date->format('n')].' '.$date->format('y');
    }
}
