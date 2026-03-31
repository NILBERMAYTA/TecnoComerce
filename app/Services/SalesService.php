<?php

namespace App\Services;

use App\Models\AperturaCaja;
use App\Models\CelularUnidad;
use App\Models\EstadoEquipo;
use App\Models\EstadoVenta;
use App\Models\LoteInventario;
use App\Models\MovimientoCaja;
use App\Models\Venta;
use App\Models\VentaDetalle;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SalesService
{
    public function __construct(
        private readonly CashRegisterService $cashRegisterService,
        private readonly InventoryControlService $inventoryControlService,
        private readonly CommissionService $commissionService,
        private readonly AuditService $auditService,
    )
    {
    }

    public function store(array $header, array $details, array $payments, int $userId, AperturaCaja $apertura): Venta
    {
        return DB::transaction(function () use ($header, $details, $payments, $userId, $apertura) {
            $sale = Venta::query()->create($header + [
                'vendedor_id' => $userId,
                'creada_por' => $userId,
                'estado_venta_id' => $this->confirmedStateId(),
            ]);

            [$costTotal, $gainTotal] = $this->attachDetails($sale, $details);

            foreach ($payments as $payment) {
                $salePayment = $sale->pagos()->create($payment);

                $this->cashRegisterService->addMovement(
                    $apertura,
                    'ingreso',
                    'venta',
                    (float) $salePayment->monto_bs,
                    $userId,
                    'Cobro de venta #' . $sale->id,
                    Venta::class,
                    $sale->id,
                );
            }

            $sale->update([
                'costo_total_bs' => round($costTotal, 2),
                'ganancia_total_bs' => round($gainTotal, 2),
            ]);

            $this->commissionService->syncForSale($sale->fresh('detalles'));
            $this->auditService->log($userId, 'ventas', $sale->id, 'creado', 'Venta confirmada con total Bs ' . number_format((float) $sale->total_bs, 2, '.', '') . '.');

            return $sale->fresh(['cliente', 'detalles.producto', 'detalles.lotes.lote', 'detalles.ventaCelular.celularUnidad', 'pagos.metodoPago', 'estadoVenta']);
        });
    }

    public function annul(Venta $sale): Venta
    {
        return DB::transaction(function () use ($sale) {
            $sale->loadMissing(['detalles.lotes.lote', 'detalles.ventaCelular.celularUnidad', 'detalles.comisionVendedor.estadoComision']);

            if ($sale->estadoVenta?->nombre === 'anulada') {
                throw new RuntimeException('La venta ya estaba anulada.');
            }

            $this->commissionService->removeForSale($sale);

            foreach ($sale->detalles as $detail) {
                foreach ($detail->lotes as $lotUsage) {
                    $lotUsage->lote->increment('cantidad_disponible', $lotUsage->cantidad);

                    $this->inventoryControlService->recordMovement(
                        $detail->producto_id,
                        $lotUsage->lote_id,
                        'anulacion_venta',
                        $lotUsage->cantidad,
                        (int) $sale->creada_por,
                        Venta::class,
                        $sale->id,
                        'Reversion de salida por anulacion',
                    );
                }

                if ($detail->ventaCelular?->celularUnidad) {
                    $detail->ventaCelular->celularUnidad->update([
                        'estado_equipo_id' => $this->availableStateId(),
                    ]);
                }
            }

            $cashMovements = MovimientoCaja::query()
                ->where('referencia_tipo', Venta::class)
                ->where('referencia_id', $sale->id)
                ->get();

            foreach ($cashMovements as $movement) {
                $this->cashRegisterService->addMovement(
                    $movement->aperturaCaja()->with('estadoApertura')->firstOrFail(),
                    'egreso',
                    'venta',
                    (float) $movement->monto_bs,
                    (int) $movement->registrado_por,
                    'Reversion por anulacion de venta #' . $sale->id,
                    Venta::class,
                    $sale->id,
                    true,
                );
            }

            $sale->update([
                'estado_venta_id' => $this->annulledStateId(),
            ]);

            $this->auditService->log((int) $sale->creada_por, 'ventas', $sale->id, 'anulado', 'Venta anulada y stock revertido.');

            return $sale->fresh(['estadoVenta']);
        });
    }

    private function attachDetails(Venta $sale, array $details): array
    {
        $costTotal = 0.0;
        $gainTotal = 0.0;

        foreach ($details as $detail) {
            $detailCost = 0.0;

            $saleDetail = VentaDetalle::query()->create([
                'venta_id' => $sale->id,
                'producto_id' => $detail['producto_id'],
                'cantidad' => $detail['cantidad'],
                'precio_unitario_bs' => $detail['precio_unitario_bs'],
                'subtotal_bs' => $detail['subtotal_bs'],
                'costo_total_bs' => 0,
                'ganancia_bruta_bs' => 0,
            ]);

            if (! empty($detail['celular_unidad_id'])) {
                $unit = CelularUnidad::query()->with('lote')->findOrFail($detail['celular_unidad_id']);

                if ((int) $unit->producto_id !== (int) $detail['producto_id']) {
                    throw new RuntimeException('La unidad IMEI no corresponde al producto seleccionado.');
                }

                if ($unit->estadoEquipo?->nombre !== 'disponible') {
                    throw new RuntimeException('La unidad IMEI seleccionada ya no esta disponible.');
                }

                $saleDetail->ventaCelular()->create([
                    'celular_unidad_id' => $unit->id,
                    'foto_caja_venta' => $detail['foto_caja_venta'] ?? null,
                    'observacion' => $detail['observacion_imei'] ?? null,
                ]);

                $detailCost = (float) $unit->lote->costo_unitario_bs;

                $saleDetail->lotes()->create([
                    'lote_id' => $unit->lote_id,
                    'cantidad' => 1,
                    'costo_unitario_bs' => $unit->lote->costo_unitario_bs,
                    'costo_total_bs' => $unit->lote->costo_unitario_bs,
                ]);

                $unit->lote->decrement('cantidad_disponible', 1);
                $unit->update(['estado_equipo_id' => $this->soldStateId()]);

                $this->inventoryControlService->recordMovement(
                    $detail['producto_id'],
                    $unit->lote_id,
                    'venta_salida',
                    1,
                    (int) $sale->creada_por,
                    Venta::class,
                    $sale->id,
                    'Salida por venta con IMEI',
                );
            } else {
                $remaining = $detail['cantidad'];
                $availableLots = LoteInventario::query()
                    ->where('producto_id', $detail['producto_id'])
                    ->where('cantidad_disponible', '>', 0)
                    ->orderBy('fecha_ingreso')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                foreach ($availableLots as $lot) {
                    if ($remaining <= 0) {
                        break;
                    }

                    $taken = min($remaining, $lot->cantidad_disponible);
                    $cost = round($taken * (float) $lot->costo_unitario_bs, 2);

                    $saleDetail->lotes()->create([
                        'lote_id' => $lot->id,
                        'cantidad' => $taken,
                        'costo_unitario_bs' => $lot->costo_unitario_bs,
                        'costo_total_bs' => $cost,
                    ]);

                    $lot->decrement('cantidad_disponible', $taken);
                    $detailCost += $cost;
                    $remaining -= $taken;

                    $this->inventoryControlService->recordMovement(
                        $detail['producto_id'],
                        $lot->id,
                        'venta_salida',
                        $taken,
                        (int) $sale->creada_por,
                        Venta::class,
                        $sale->id,
                        'Salida por venta FIFO',
                    );
                }

                if ($remaining > 0) {
                    throw new RuntimeException('No hay stock suficiente para completar la venta con FIFO.');
                }
            }

            $detailGain = round((float) $detail['subtotal_bs'] - $detailCost, 2);

            $saleDetail->update([
                'costo_total_bs' => round($detailCost, 2),
                'ganancia_bruta_bs' => $detailGain,
            ]);

            $costTotal += $detailCost;
            $gainTotal += $detailGain;
        }

        return [$costTotal, $gainTotal];
    }

    private function confirmedStateId(): int
    {
        return (int) EstadoVenta::query()->where('nombre', 'confirmada')->value('id');
    }

    private function annulledStateId(): int
    {
        return (int) EstadoVenta::query()->where('nombre', 'anulada')->value('id');
    }

    private function soldStateId(): int
    {
        return (int) EstadoEquipo::query()->where('nombre', 'vendido')->value('id');
    }

    private function availableStateId(): int
    {
        return (int) EstadoEquipo::query()->where('nombre', 'disponible')->value('id');
    }
}
