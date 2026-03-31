<?php

namespace App\Services;

use App\Models\ComisionVendedor;
use App\Models\EstadoComision;
use App\Models\ReglaComision;
use App\Models\Venta;
use App\Models\VentaDetalle;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CommissionService
{
    public function __construct(private readonly AuditService $auditService)
    {
    }

    public function syncForSale(Venta $sale): void
    {
        $sale->loadMissing('detalles.comisionVendedor', 'detalles.producto');

        foreach ($sale->detalles as $detail) {
            $this->upsertForDetail($sale, $detail);
        }
    }

    public function removeForSale(Venta $sale): void
    {
        $sale->loadMissing('detalles.comisionVendedor.estadoComision');

        foreach ($sale->detalles as $detail) {
            $commission = $detail->comisionVendedor;

            if (! $commission) {
                continue;
            }

            if ($commission->estadoComision?->nombre === 'pagado') {
                throw new RuntimeException('No puedes anular la venta porque ya tiene comisiones pagadas.');
            }

            $commission->delete();
        }
    }

    public function markAsPaid(ComisionVendedor $commission): ComisionVendedor
    {
        return DB::transaction(function () use ($commission) {
            $commission->update([
                'estado_comision_id' => $this->stateId('pagado'),
                'fecha_pago' => now(),
            ]);

            $this->auditService->log((int) auth()->id(), 'comisiones_vendedores', $commission->id, 'pagado', 'Comision marcada como pagada.');

            return $commission->fresh(['ventaDetalle.venta', 'vendedor', 'reglaComision', 'estadoComision']);
        });
    }

    public function markAsPending(ComisionVendedor $commission): ComisionVendedor
    {
        return DB::transaction(function () use ($commission) {
            $commission->update([
                'estado_comision_id' => $this->stateId('pendiente'),
                'fecha_pago' => null,
            ]);

            $this->auditService->log((int) auth()->id(), 'comisiones_vendedores', $commission->id, 'pendiente', 'Comision devuelta a pendiente.');

            return $commission->fresh(['ventaDetalle.venta', 'vendedor', 'reglaComision', 'estadoComision']);
        });
    }

    private function upsertForDetail(Venta $sale, VentaDetalle $detail): void
    {
        $rule = $this->resolveRule((float) $detail->ganancia_bruta_bs, $sale->fecha_venta?->toDateString());
        $percentage = $rule ? (float) $rule->porcentaje : 0.0;
        $amount = round(((float) $detail->ganancia_bruta_bs * $percentage) / 100, 2);

        $commission = ComisionVendedor::query()->updateOrCreate(
            ['venta_detalle_id' => $detail->id],
            [
                'vendedor_id' => $sale->vendedor_id,
                'regla_comision_id' => $rule?->id,
                'ganancia_base_bs' => $detail->ganancia_bruta_bs,
                'porcentaje_aplicado' => $percentage,
                'monto_comision_bs' => $amount,
                'estado_comision_id' => $this->stateId('pendiente'),
                'fecha_calculo' => now(),
                'fecha_pago' => null,
            ],
        );

        $this->auditService->log($sale->vendedor_id, 'comisiones_vendedores', $commission->id, 'calculado', 'Comision calculada desde venta #' . $sale->id . '.');
    }

    private function resolveRule(float $gain, ?string $saleDate): ?ReglaComision
    {
        $date = $saleDate ? Carbon::parse($saleDate)->toDateString() : now()->toDateString();

        return ReglaComision::query()
            ->where('activa', true)
            ->whereDate('vigencia_desde', '<=', $date)
            ->where(function ($query) use ($date) {
                $query->whereNull('vigencia_hasta')
                    ->orWhereDate('vigencia_hasta', '>=', $date);
            })
            ->where('ganancia_min_bs', '<=', $gain)
            ->where(function ($query) use ($gain) {
                $query->whereNull('ganancia_max_bs')
                    ->orWhere('ganancia_max_bs', '>=', $gain);
            })
            ->orderByDesc('ganancia_min_bs')
            ->first();
    }

    private function stateId(string $name): int
    {
        return (int) EstadoComision::query()->where('nombre', $name)->value('id');
    }
}
