<?php

namespace App\Services;

use App\Models\Compra;
use App\Models\CompraDetalle;
use App\Models\EstadoLote;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PurchaseInventoryService
{
    public function __construct(
        private readonly InventoryControlService $inventoryControlService,
        private readonly AccountsPayableService $accountsPayableService,
        private readonly AuditService $auditService,
    )
    {
    }

    public function store(array $header, array $details, int $userId): Compra
    {
        return DB::transaction(function () use ($header, $details, $userId) {
            $compra = Compra::query()->create($header + [
                'registrado_por' => $userId,
            ]);

            $this->syncDetailsAndLots($compra, $details);
            $this->accountsPayableService->syncFromPurchase($compra->fresh());
            $this->auditService->log($userId, 'compras', $compra->id, 'creado', 'Compra registrada con total Bs ' . number_format((float) $compra->total_bs, 2, '.', '') . '.');

            return $compra->load(['proveedor', 'moneda', 'estadoCompra', 'detalles.producto']);
        });
    }

    public function update(Compra $compra, array $header, array $details): Compra
    {
        return DB::transaction(function () use ($compra, $header, $details) {
            $this->assertPurchaseCanBeResynced($compra);

            $compra->update($header);
            $compra->load('detalles.lote');

            foreach ($compra->detalles as $detalle) {
                $detalle->lote()?->delete();
            }

            $compra->detalles()->delete();
            $this->inventoryControlService->deleteMovementsByReference(Compra::class, $compra->id);

            $this->syncDetailsAndLots($compra->fresh(), $details);
            $this->accountsPayableService->syncFromPurchase($compra->fresh());
            $this->auditService->log((int) auth()->id(), 'compras', $compra->id, 'actualizado', 'Compra resincronizada con nuevos detalles.');

            return $compra->fresh(['proveedor', 'moneda', 'estadoCompra', 'detalles.producto']);
        });
    }

    public function delete(Compra $compra): void
    {
        DB::transaction(function () use ($compra) {
            $this->assertPurchaseCanBeResynced($compra);

            $compra->load('detalles.lote');

            foreach ($compra->detalles as $detalle) {
                $detalle->lote()?->delete();
            }

            $compra->detalles()->delete();
            $this->inventoryControlService->deleteMovementsByReference(Compra::class, $compra->id);
            $this->accountsPayableService->deleteByPurchase($compra);
            $this->auditService->log((int) auth()->id(), 'compras', $compra->id, 'eliminado', 'Compra eliminada.');
            $compra->delete();
        });
    }

    public function assertPurchaseCanBeResynced(Compra $compra): void
    {
        $compra->loadMissing('detalles.lote.celulares', 'cuentaPorPagar.pagos');

        foreach ($compra->detalles as $detalle) {
            $lote = $detalle->lote;

            if (! $lote) {
                continue;
            }

            if ($lote->cantidad_disponible !== $lote->cantidad_inicial) {
                throw new RuntimeException('La compra no se puede modificar porque uno o mas lotes ya tuvieron movimientos.');
            }

            if ($lote->celulares->isNotEmpty()) {
                throw new RuntimeException('La compra no se puede modificar porque ya hay unidades IMEI registradas sobre sus lotes.');
            }
        }

        $account = $compra->cuentaPorPagar;

        if ($account && $account->pagos->isNotEmpty()) {
            $paidAmount = round((float) $account->pagos->sum('monto_bs'), 2);

            if ($paidAmount > 0) {
                throw new RuntimeException('La compra no se puede modificar porque su cuenta por pagar ya tiene pagos registrados.');
            }
        }
    }

    private function syncDetailsAndLots(Compra $compra, array $details): void
    {
        $estadoLoteId = EstadoLote::query()->where('nombre', 'activo')->value('id');

        foreach ($details as $detail) {
            $compraDetalle = CompraDetalle::query()->create([
                'compra_id' => $compra->id,
                'producto_id' => $detail['producto_id'],
                'cantidad' => $detail['cantidad'],
                'costo_unitario_original' => $detail['costo_unitario_original'],
                'moneda_id' => $compra->moneda_id,
                'tipo_cambio_aplicado' => $detail['tipo_cambio_aplicado'],
                'costo_unitario_bs' => $detail['costo_unitario_bs'],
                'subtotal_bs' => $detail['subtotal_bs'],
            ]);

            $lote = $compraDetalle->lote()->create([
                'producto_id' => $detail['producto_id'],
                'proveedor_id' => $compra->proveedor_id,
                'fecha_ingreso' => $compra->fecha_compra,
                'cantidad_inicial' => $detail['cantidad'],
                'cantidad_disponible' => $detail['cantidad'],
                'costo_unitario_bs' => $detail['costo_unitario_bs'],
                'moneda_origen_id' => $compra->moneda_id,
                'costo_unitario_origen' => $detail['costo_unitario_original'],
                'tipo_cambio_aplicado' => $detail['tipo_cambio_aplicado'],
                'estado_lote_id' => $estadoLoteId,
            ]);

            $this->inventoryControlService->recordMovement(
                $detail['producto_id'],
                $lote->id,
                'compra_entrada',
                $detail['cantidad'],
                (int) $compra->registrado_por,
                Compra::class,
                $compra->id,
                'Ingreso por compra',
            );
        }
    }
}
