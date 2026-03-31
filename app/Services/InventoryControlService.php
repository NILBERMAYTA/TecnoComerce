<?php

namespace App\Services;

use App\Models\AjusteInventario;
use App\Models\ConteoInventario;
use App\Models\ConteoInventarioDetalle;
use App\Models\EstadoConteoInventario;
use App\Models\LoteInventario;
use App\Models\MovimientoInventario;
use App\Models\TipoAjusteInventario;
use App\Models\TipoMovimientoInventario;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InventoryControlService
{
    public function recordMovement(int $productoId, ?int $loteId, string $movementTypeName, int $quantity, int $userId, ?string $referenceType = null, ?int $referenceId = null, ?string $note = null): MovimientoInventario
    {
        $typeId = (int) TipoMovimientoInventario::query()->where('nombre', $movementTypeName)->value('id');

        return MovimientoInventario::query()->create([
            'fecha_movimiento' => now(),
            'producto_id' => $productoId,
            'lote_id' => $loteId,
            'tipo_movimiento_inventario_id' => $typeId,
            'cantidad' => $quantity,
            'referencia_tipo' => $referenceType,
            'referencia_id' => $referenceId,
            'observacion' => $note,
            'registrado_por' => $userId,
        ]);
    }

    public function deleteMovementsByReference(string $referenceType, int $referenceId): void
    {
        MovimientoInventario::query()
            ->where('referencia_tipo', $referenceType)
            ->where('referencia_id', $referenceId)
            ->delete();
    }

    public function createAdjustment(array $payload, int $userId): AjusteInventario
    {
        return DB::transaction(function () use ($payload, $userId) {
            $lot = $payload['lote_id']
                ? LoteInventario::query()->lockForUpdate()->findOrFail($payload['lote_id'])
                : null;

            if ($lot && (int) $lot->producto_id !== (int) $payload['producto_id']) {
                throw new RuntimeException('El lote seleccionado no pertenece al producto.');
            }

            $adjustment = AjusteInventario::query()->create([
                'fecha_ajuste' => now(),
                'producto_id' => $payload['producto_id'],
                'lote_id' => $payload['lote_id'],
                'tipo_ajuste_inventario_id' => $payload['tipo_ajuste_inventario_id'],
                'cantidad' => $payload['cantidad'],
                'costo_unitario_bs' => $lot?->costo_unitario_bs,
                'motivo' => $payload['motivo'],
                'autorizado_por' => $payload['autorizado_por'],
                'registrado_por' => $userId,
            ]);

            $type = TipoAjusteInventario::query()->findOrFail($payload['tipo_ajuste_inventario_id']);
            $isPositive = in_array($type->nombre, ['sobrante', 'correccion'], true);
            $delta = $isPositive ? $payload['cantidad'] : -$payload['cantidad'];

            if ($lot) {
                $nextStock = $lot->cantidad_disponible + $delta;

                if ($nextStock < 0) {
                    throw new RuntimeException('El ajuste deja stock negativo en el lote.');
                }

                $lot->update(['cantidad_disponible' => $nextStock]);
            }

            $this->recordMovement(
                $payload['producto_id'],
                $payload['lote_id'],
                $isPositive ? 'ajuste_entrada' : ($type->nombre === 'dano' ? 'merma' : 'ajuste_salida'),
                abs($delta),
                $userId,
                AjusteInventario::class,
                $adjustment->id,
                $payload['motivo'],
            );

            return $adjustment->fresh(['producto', 'lote', 'tipoAjuste', 'registradoPor', 'autorizadoPor']);
        });
    }

    public function createCount(array $header, array $details, int $userId): ConteoInventario
    {
        return DB::transaction(function () use ($header, $details, $userId) {
            $count = ConteoInventario::query()->create([
                'fecha_conteo' => now(),
                'nombre' => $header['nombre'],
                'estado_conteo_inventario_id' => $this->stateId('abierto'),
                'observacion' => $header['observacion'],
                'registrado_por' => $userId,
            ]);

            foreach ($details as $detail) {
                ConteoInventarioDetalle::query()->create([
                    'conteo_id' => $count->id,
                    'producto_id' => $detail['producto_id'],
                    'lote_id' => $detail['lote_id'],
                    'stock_sistema' => $detail['stock_sistema'],
                    'stock_fisico' => $detail['stock_fisico'],
                    'diferencia' => $detail['stock_fisico'] - $detail['stock_sistema'],
                    'observacion' => $detail['observacion'],
                ]);
            }

            return $count->fresh(['estadoConteo', 'detalles.producto', 'detalles.lote']);
        });
    }

    public function applyCount(ConteoInventario $count, int $userId): ConteoInventario
    {
        return DB::transaction(function () use ($count, $userId) {
            $count->loadMissing('detalles.lote', 'estadoConteo');

            if ($count->estadoConteo?->nombre === 'aplicado') {
                throw new RuntimeException('El conteo ya fue aplicado.');
            }

            foreach ($count->detalles as $detail) {
                if (! $detail->lote_id || $detail->diferencia === 0) {
                    continue;
                }

                $lot = LoteInventario::query()->lockForUpdate()->findOrFail($detail->lote_id);
                $nextStock = $lot->cantidad_disponible + $detail->diferencia;

                if ($nextStock < 0) {
                    throw new RuntimeException('Aplicar el conteo dejaria stock negativo en un lote.');
                }

                $lot->update(['cantidad_disponible' => $nextStock]);

                $this->recordMovement(
                    $detail->producto_id,
                    $detail->lote_id,
                    $detail->diferencia > 0 ? 'ajuste_entrada' : 'ajuste_salida',
                    abs($detail->diferencia),
                    $userId,
                    ConteoInventario::class,
                    $count->id,
                    'Aplicacion de conteo de inventario',
                );
            }

            $count->update([
                'estado_conteo_inventario_id' => $this->stateId('aplicado'),
            ]);

            return $count->fresh(['estadoConteo', 'detalles.producto', 'detalles.lote']);
        });
    }

    public function closeCount(ConteoInventario $count): ConteoInventario
    {
        if ($count->estadoConteo?->nombre === 'aplicado') {
            throw new RuntimeException('No puedes cerrar un conteo ya aplicado.');
        }

        $count->update([
            'estado_conteo_inventario_id' => $this->stateId('cerrado'),
        ]);

        return $count->fresh('estadoConteo');
    }

    private function stateId(string $name): int
    {
        return (int) EstadoConteoInventario::query()->where('nombre', $name)->value('id');
    }
}
