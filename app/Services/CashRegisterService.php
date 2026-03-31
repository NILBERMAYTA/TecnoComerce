<?php

namespace App\Services;

use App\Models\AperturaCaja;
use App\Models\Caja;
use App\Models\CategoriaMovimientoCaja;
use App\Models\EstadoAperturaCaja;
use App\Models\MovimientoCaja;
use App\Models\TipoMovimientoCaja;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CashRegisterService
{
    public function __construct(private readonly AuditService $auditService)
    {
    }

    public function open(int $cajaId, int $userId, float $initialAmount, ?string $note = null): AperturaCaja
    {
        return DB::transaction(function () use ($cajaId, $userId, $initialAmount, $note) {
            $this->assertUserHasNoOpenRegister($userId);

            $opening = AperturaCaja::query()->create([
                'caja_id' => $cajaId,
                'usuario_id' => $userId,
                'fecha_apertura' => now(),
                'monto_inicial_bs' => round($initialAmount, 2),
                'estado_apertura_id' => $this->getOpenStateId(),
                'observacion' => $note ?: null,
            ]);

            $this->auditService->log($userId, 'aperturas_caja', $opening->id, 'apertura', 'Caja abierta con monto inicial Bs ' . number_format($initialAmount, 2, '.', '') . '.');

            return $opening;
        });
    }

    public function close(AperturaCaja $apertura, float $physicalAmount, ?string $note = null): AperturaCaja
    {
        return DB::transaction(function () use ($apertura, $physicalAmount, $note) {
            if ($apertura->estadoApertura?->nombre !== 'abierta') {
                throw new RuntimeException('La apertura seleccionada ya esta cerrada.');
            }

            $apertura->loadMissing('movimientos.tipoMovimiento');

            $cashFlow = $apertura->movimientos->sum(function ($movement) {
                return $movement->tipoMovimiento?->nombre === 'egreso'
                    ? -(float) $movement->monto_bs
                    : (float) $movement->monto_bs;
            });

            $systemAmount = round((float) $apertura->monto_inicial_bs + $cashFlow, 2);
            $physicalAmount = round($physicalAmount, 2);

            $apertura->update([
                'fecha_cierre' => now(),
                'monto_final_sistema_bs' => $systemAmount,
                'monto_final_fisico_bs' => $physicalAmount,
                'diferencia_bs' => round($physicalAmount - $systemAmount, 2),
                'estado_apertura_id' => $this->getClosedStateId(),
                'observacion' => $note ?: $apertura->observacion,
            ]);

            $this->auditService->log((int) $apertura->usuario_id, 'aperturas_caja', $apertura->id, 'cierre', 'Caja cerrada con diferencia Bs ' . number_format((float) $apertura->diferencia_bs, 2, '.', '') . '.');

            return $apertura->fresh(['caja', 'usuario', 'estadoApertura', 'movimientos']);
        });
    }

    public function addMovement(AperturaCaja $apertura, string $movementType, string $categoryName, float $amount, int $userId, ?string $description = null, ?string $referenceType = null, ?int $referenceId = null, bool $allowClosed = false): MovimientoCaja
    {
        if (! $allowClosed && $apertura->estadoApertura?->nombre !== 'abierta') {
            throw new RuntimeException('No puedes registrar movimientos sobre una caja cerrada.');
        }

        $movement = MovimientoCaja::query()->create([
            'apertura_caja_id' => $apertura->id,
            'fecha_movimiento' => now(),
            'tipo_movimiento_caja_id' => TipoMovimientoCaja::query()->where('nombre', $movementType)->value('id'),
            'categoria_movimiento_caja_id' => CategoriaMovimientoCaja::query()->where('nombre', $categoryName)->value('id'),
            'referencia_tipo' => $referenceType,
            'referencia_id' => $referenceId,
            'monto_bs' => round($amount, 2),
            'descripcion' => $description,
            'registrado_por' => $userId,
        ]);

        $this->auditService->log($userId, 'movimientos_caja', $movement->id, 'creado', 'Movimiento de caja ' . $movementType . ' por Bs ' . number_format($amount, 2, '.', '') . '.');

        return $movement;
    }

    public function getOpenRegisterForUser(int $userId): ?AperturaCaja
    {
        return AperturaCaja::query()
            ->with(['caja', 'estadoApertura', 'movimientos.tipoMovimiento', 'movimientos.categoriaMovimiento'])
            ->where('usuario_id', $userId)
            ->where('estado_apertura_id', $this->getOpenStateId())
            ->latest('fecha_apertura')
            ->first();
    }

    private function assertUserHasNoOpenRegister(int $userId): void
    {
        $openRegister = AperturaCaja::query()
            ->where('usuario_id', $userId)
            ->where('estado_apertura_id', $this->getOpenStateId())
            ->exists();

        if ($openRegister) {
            throw new RuntimeException('El usuario ya tiene una caja abierta.');
        }
    }

    private function getOpenStateId(): int
    {
        return (int) EstadoAperturaCaja::query()->where('nombre', 'abierta')->value('id');
    }

    private function getClosedStateId(): int
    {
        return (int) EstadoAperturaCaja::query()->where('nombre', 'cerrada')->value('id');
    }
}
