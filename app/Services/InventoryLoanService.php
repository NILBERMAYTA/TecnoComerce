<?php

namespace App\Services;

use App\Models\EstadoPrestamo;
use App\Models\LoteInventario;
use App\Models\MovimientoInventario;
use App\Models\PrestamoInventario;
use App\Models\PrestamoInventarioDetalle;
use App\Models\TipoPrestamoInventario;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InventoryLoanService
{
    public function __construct(
        private readonly InventoryControlService $inventoryControlService,
        private readonly AuditService $auditService,
    )
    {
    }

    public function store(array $header, array $details, int $userId): PrestamoInventario
    {
        return DB::transaction(function () use ($header, $details, $userId) {
            $loan = PrestamoInventario::query()->create($header + [
                'registrado_por' => $userId,
            ]);

            $this->syncDetails($loan, $details);
            $this->applyInventoryImpact($loan, $userId);
            $this->auditService->log($userId, 'prestamos_inventario', $loan->id, 'creado', 'Prestamo registrado.');

            return $loan->fresh(['tipoPrestamo', 'tipoTercero', 'proveedor', 'cliente', 'estadoPrestamo', 'detalles.producto', 'detalles.estadoReposicion']);
        });
    }

    public function update(PrestamoInventario $loan, array $header, array $details, int $userId): PrestamoInventario
    {
        return DB::transaction(function () use ($loan, $header, $details, $userId) {
            $this->assertLoanCanBeResynced($loan);
            $this->revertInventoryImpact($loan, $userId);

            $loan->detalles()->delete();
            $loan->update($header);

            $this->syncDetails($loan, $details);
            $this->applyInventoryImpact($loan->fresh('tipoPrestamo', 'detalles'), $userId);
            $this->auditService->log($userId, 'prestamos_inventario', $loan->id, 'actualizado', 'Prestamo actualizado.');

            return $loan->fresh(['tipoPrestamo', 'tipoTercero', 'proveedor', 'cliente', 'estadoPrestamo', 'detalles.producto', 'detalles.estadoReposicion']);
        });
    }

    public function delete(PrestamoInventario $loan, int $userId): void
    {
        DB::transaction(function () use ($loan, $userId) {
            $this->assertLoanCanBeResynced($loan);
            $this->revertInventoryImpact($loan, $userId);
            $loan->detalles()->delete();
            $this->auditService->log($userId, 'prestamos_inventario', $loan->id, 'eliminado', 'Prestamo eliminado.');
            $loan->delete();
        });
    }

    public function assertLoanCanBeResynced(PrestamoInventario $loan): void
    {
        $loan->loadMissing('detalles.estadoReposicion');

        $hasFollowUp = $loan->detalles->contains(fn ($detail) => $detail->estadoReposicion?->nombre !== 'pendiente');

        if ($hasFollowUp) {
            throw new RuntimeException('El prestamo ya tiene seguimiento de reposicion y no se puede reescribir automaticamente.');
        }
    }

    private function syncDetails(PrestamoInventario $loan, array $details): void
    {
        foreach ($details as $detail) {
            PrestamoInventarioDetalle::query()->create([
                'prestamo_id' => $loan->id,
                'producto_id' => $detail['producto_id'],
                'cantidad' => $detail['cantidad'],
                'costo_referencia_bs' => $detail['costo_referencia_bs'],
                'estado_reposicion_id' => $detail['estado_reposicion_id'],
            ]);
        }
    }

    private function applyInventoryImpact(PrestamoInventario $loan, int $userId): void
    {
        $loan->loadMissing('tipoPrestamo', 'detalles.producto');

        if ($loan->tipoPrestamo?->nombre !== 'entregado') {
            foreach ($loan->detalles as $detail) {
                $this->inventoryControlService->recordMovement(
                    $detail->producto_id,
                    null,
                    'prestamo_recibido',
                    (int) $detail->cantidad,
                    $userId,
                    PrestamoInventario::class,
                    $loan->id,
                    'Prestamo recibido registrado sin impacto en lotes por limitacion del esquema actual.',
                );
            }

            return;
        }

        foreach ($loan->detalles as $detail) {
            $remaining = (int) $detail->cantidad;
            $lots = LoteInventario::query()
                ->where('producto_id', $detail->producto_id)
                ->where('cantidad_disponible', '>', 0)
                ->orderBy('fecha_ingreso')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            foreach ($lots as $lot) {
                if ($remaining <= 0) {
                    break;
                }

                $taken = min($remaining, (int) $lot->cantidad_disponible);
                $lot->update([
                    'cantidad_disponible' => $lot->cantidad_disponible - $taken,
                ]);

                $this->inventoryControlService->recordMovement(
                    $detail->producto_id,
                    $lot->id,
                    'prestamo_entregado',
                    $taken,
                    $userId,
                    PrestamoInventario::class,
                    $loan->id,
                    'Salida por prestamo de inventario',
                );

                $remaining -= $taken;
            }

            if ($remaining > 0) {
                throw new RuntimeException('No hay stock suficiente para prestar ' . ($detail->producto?->nombre ?? 'el producto seleccionado') . '.');
            }
        }
    }

    private function revertInventoryImpact(PrestamoInventario $loan, int $userId): void
    {
        $loan->loadMissing('tipoPrestamo', 'detalles');

        $movements = MovimientoInventario::query()
            ->where('referencia_tipo', PrestamoInventario::class)
            ->where('referencia_id', $loan->id)
            ->lockForUpdate()
            ->get();

        if ($loan->tipoPrestamo?->nombre === 'entregado') {
            foreach ($movements as $movement) {
                if (! $movement->lote_id) {
                    continue;
                }

                $lot = LoteInventario::query()->lockForUpdate()->find($movement->lote_id);

                if ($lot) {
                    $lot->update([
                        'cantidad_disponible' => $lot->cantidad_disponible + $movement->cantidad,
                    ]);
                }
            }
        }

        $this->inventoryControlService->deleteMovementsByReference(PrestamoInventario::class, $loan->id);
    }

    public function buildHeaderPayload(array $validated): array
    {
        return [
            'tipo_prestamo_id' => (int) $validated['tipo_prestamo_id'],
            'tipo_tercero_id' => (int) $validated['tipo_tercero_id'],
            'proveedor_id' => $validated['proveedor_id'] ? (int) $validated['proveedor_id'] : null,
            'cliente_id' => $validated['cliente_id'] ? (int) $validated['cliente_id'] : null,
            'nombre_tercero' => $validated['nombre_tercero'] !== '' ? $validated['nombre_tercero'] : null,
            'fecha_prestamo' => Carbon::parse($validated['fecha_prestamo']),
            'fecha_limite' => $validated['fecha_limite'] ? Carbon::parse($validated['fecha_limite']) : null,
            'estado_prestamo_id' => (int) $validated['estado_prestamo_id'],
            'observacion' => $validated['observacion'] !== '' ? $validated['observacion'] : null,
        ];
    }

    public function defaultStateId(): int
    {
        return (int) EstadoPrestamo::query()->where('nombre', 'pendiente')->value('id');
    }

    public function outgoingTypeId(): int
    {
        return (int) TipoPrestamoInventario::query()->where('nombre', 'entregado')->value('id');
    }
}
