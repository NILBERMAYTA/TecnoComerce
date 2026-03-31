<?php

namespace App\Livewire\Reportes;

use App\Models\AperturaCaja;
use App\Models\ComisionVendedor;
use App\Models\CuentaPorPagar;
use App\Models\LoteInventario;
use App\Models\MovimientoCaja;
use App\Models\Venta;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ReportManagement extends Component
{
    public string $date_from = '';
    public string $date_to = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('reportes.ver'), 403);
        $this->date_from = now()->startOfMonth()->toDateString();
        $this->date_to = now()->toDateString();
    }

    public function render()
    {
        $from = Carbon::parse($this->date_from)->startOfDay();
        $to = Carbon::parse($this->date_to)->endOfDay();

        $salesQuery = Venta::query()->whereBetween('fecha_venta', [$from, $to]);
        $cashQuery = MovimientoCaja::query()->whereBetween('fecha_movimiento', [$from, $to]);

        $topProducts = DB::table('venta_detalles')
            ->join('productos', 'productos.id', '=', 'venta_detalles.producto_id')
            ->join('ventas', 'ventas.id', '=', 'venta_detalles.venta_id')
            ->select('productos.nombre', DB::raw('SUM(venta_detalles.cantidad) as total_cantidad'), DB::raw('SUM(venta_detalles.subtotal_bs) as total_bs'))
            ->whereBetween('ventas.fecha_venta', [$from, $to])
            ->groupBy('productos.nombre')
            ->orderByDesc('total_cantidad')
            ->limit(5)
            ->get();

        $salesByDay = DB::table('ventas')
            ->selectRaw('DATE(fecha_venta) as fecha, COUNT(*) as total_ventas, SUM(total_bs) as total_bs, SUM(ganancia_total_bs) as ganancia_bs')
            ->whereBetween('fecha_venta', [$from, $to])
            ->groupByRaw('DATE(fecha_venta)')
            ->orderBy('fecha')
            ->get();

        return view('livewire.reportes.report-management', [
            'stats' => [
                'ventas' => (clone $salesQuery)->count(),
                'ventas_total' => (float) ((clone $salesQuery)->sum('total_bs') ?: 0),
                'ganancia_total' => (float) ((clone $salesQuery)->sum('ganancia_total_bs') ?: 0),
                'saldo_proveedores' => (float) (CuentaPorPagar::query()->sum('saldo_bs') ?: 0),
                'stock_critico' => LoteInventario::query()->whereColumn('cantidad_disponible', '<=', 'cantidad_inicial')->where('cantidad_disponible', '<=', 3)->count(),
                'comisiones_pendientes' => (float) (ComisionVendedor::query()->whereHas('estadoComision', fn ($query) => $query->where('nombre', 'pendiente'))->sum('monto_comision_bs') ?: 0),
                'movimientos_caja' => (clone $cashQuery)->count(),
                'cajas_abiertas' => AperturaCaja::query()->whereHas('estadoApertura', fn ($query) => $query->where('nombre', 'abierta'))->count(),
            ],
            'ventasRecientes' => Venta::query()->with(['cliente', 'vendedor'])->whereBetween('fecha_venta', [$from, $to])->latest('fecha_venta')->limit(8)->get(),
            'topProducts' => $topProducts,
            'stockBajo' => LoteInventario::query()->with(['producto', 'proveedor'])->where('cantidad_disponible', '<=', 3)->orderBy('cantidad_disponible')->limit(8)->get(),
            'cuentasVencidas' => CuentaPorPagar::query()->with('proveedor')->whereDate('fecha_vencimiento', '<', now()->toDateString())->where('saldo_bs', '>', 0)->orderBy('fecha_vencimiento')->limit(8)->get(),
            'movimientosCaja' => MovimientoCaja::query()->with(['tipoMovimiento', 'categoriaMovimiento', 'registradoPor'])->whereBetween('fecha_movimiento', [$from, $to])->latest('fecha_movimiento')->limit(8)->get(),
            'salesByDay' => $salesByDay,
        ]);
    }
}
