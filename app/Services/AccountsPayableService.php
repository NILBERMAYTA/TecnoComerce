<?php

namespace App\Services;

use App\Models\Compra;
use App\Models\CuentaPorPagar;
use App\Models\EstadoCuentaPorPagar;
use App\Models\PagoCuentaPorPagar;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AccountsPayableService
{
    public function __construct(private readonly AuditService $auditService)
    {
    }

    public function syncFromPurchase(Compra $compra): CuentaPorPagar
    {
        return DB::transaction(function () use ($compra) {
            $compra->loadMissing('cuentaPorPagar.pagos', 'estadoCompra');

            $account = $compra->cuentaPorPagar;
            $total = round((float) $compra->total_bs, 2);
            $recordedPaid = $account ? round((float) $account->pagos->sum('monto_bs'), 2) : 0.0;
            $purchaseMarkedAsPaid = strcasecmp((string) $compra->estadoCompra?->nombre, 'pagado') === 0;
            $paid = $purchaseMarkedAsPaid ? $total : $recordedPaid;

            if ($recordedPaid > $total) {
                throw new RuntimeException('La compra no se puede reducir porque ya tiene pagos registrados por un monto mayor.');
            }

            $payload = [
                'proveedor_id' => $compra->proveedor_id,
                'fecha_origen' => $compra->fecha_compra,
                'monto_total_bs' => $total,
                'saldo_bs' => round($total - $paid, 2),
                'fecha_vencimiento' => $compra->fecha_compra ? $compra->fecha_compra->copy()->addDays(30)->toDateString() : null,
                'observacion' => $compra->observacion,
            ];

            if ($account) {
                $account->update($payload + [
                    'estado_cuenta_por_pagar_id' => $this->resolveStateId($payload['saldo_bs'], $total, $payload['fecha_vencimiento']),
                ]);
                $action = 'actualizado';
            } else {
                $account = CuentaPorPagar::query()->create($payload + [
                    'compra_id' => $compra->id,
                    'estado_cuenta_por_pagar_id' => $this->resolveStateId($payload['saldo_bs'], $total, $payload['fecha_vencimiento']),
                ]);
                $action = 'creado';
            }

            $this->auditService->log((int) $compra->registrado_por, 'cuentas_por_pagar', $account->id, $action, 'Cuenta por pagar sincronizada desde compra #' . $compra->id . '.');

            return $account->fresh(['proveedor', 'compra', 'estadoCuenta', 'pagos']);
        });
    }

    public function deleteByPurchase(Compra $compra): void
    {
        DB::transaction(function () use ($compra) {
            $account = CuentaPorPagar::query()->with('pagos')->where('compra_id', $compra->id)->first();

            if (! $account) {
                return;
            }

            if ($account->pagos->isNotEmpty()) {
                throw new RuntimeException('La compra no se puede eliminar porque su cuenta por pagar ya tiene pagos registrados.');
            }

            $this->auditService->log((int) auth()->id(), 'cuentas_por_pagar', $account->id, 'eliminado', 'Cuenta por pagar eliminada por borrado de compra origen.');
            $account->delete();
        });
    }

    public function createManual(array $payload): CuentaPorPagar
    {
        $total = round((float) $payload['monto_total_bs'], 2);

        $account = CuentaPorPagar::query()->create([
            'proveedor_id' => $payload['proveedor_id'],
            'compra_id' => null,
            'fecha_origen' => Carbon::parse($payload['fecha_origen']),
            'monto_total_bs' => $total,
            'saldo_bs' => $total,
            'fecha_vencimiento' => $payload['fecha_vencimiento'],
            'estado_cuenta_por_pagar_id' => $this->resolveStateId($total, $total, $payload['fecha_vencimiento']),
            'observacion' => $payload['observacion'],
        ]);

        $this->auditService->log((int) auth()->id(), 'cuentas_por_pagar', $account->id, 'creado', 'Cuenta manual creada.');

        return $account;
    }

    public function updateManual(CuentaPorPagar $account, array $payload): CuentaPorPagar
    {
        if ($account->compra_id) {
            throw new RuntimeException('Las cuentas generadas desde compras se editan desde la compra origen.');
        }

        return DB::transaction(function () use ($account, $payload) {
            $account->loadMissing('pagos');

            $total = round((float) $payload['monto_total_bs'], 2);
            $paid = round((float) $account->pagos->sum('monto_bs'), 2);

            if ($paid > $total) {
                throw new RuntimeException('No puedes dejar la cuenta por debajo de lo ya pagado.');
            }

            $saldo = round($total - $paid, 2);

            $account->update([
                'proveedor_id' => $payload['proveedor_id'],
                'fecha_origen' => Carbon::parse($payload['fecha_origen']),
                'monto_total_bs' => $total,
                'saldo_bs' => $saldo,
                'fecha_vencimiento' => $payload['fecha_vencimiento'],
                'estado_cuenta_por_pagar_id' => $this->resolveStateId($saldo, $total, $payload['fecha_vencimiento']),
                'observacion' => $payload['observacion'],
            ]);

            $this->auditService->log((int) auth()->id(), 'cuentas_por_pagar', $account->id, 'actualizado', 'Cuenta manual actualizada.');

            return $account->fresh(['proveedor', 'estadoCuenta', 'pagos']);
        });
    }

    public function deleteManual(CuentaPorPagar $account): void
    {
        if ($account->compra_id) {
            throw new RuntimeException('Las cuentas vinculadas a compras se eliminan desde la compra origen.');
        }

        $hasPayments = PagoCuentaPorPagar::query()->where('cuenta_por_pagar_id', $account->id)->exists();

        if ($hasPayments) {
            throw new RuntimeException('No puedes eliminar una cuenta que ya tiene pagos registrados.');
        }

        $this->auditService->log((int) auth()->id(), 'cuentas_por_pagar', $account->id, 'eliminado', 'Cuenta manual eliminada.');
        $account->delete();
    }

    public function addPayment(CuentaPorPagar $account, array $payload, int $userId, CashRegisterService $cashRegisterService): PagoCuentaPorPagar
    {
        return DB::transaction(function () use ($account, $payload, $userId, $cashRegisterService) {
            $account = CuentaPorPagar::query()->lockForUpdate()->with('pagos')->findOrFail($account->id);
            $amount = round((float) $payload['monto_bs'], 2);

            if ($amount <= 0) {
                throw new RuntimeException('El pago debe ser mayor que cero.');
            }

            if ($amount > (float) $account->saldo_bs) {
                throw new RuntimeException('El pago supera el saldo pendiente de la cuenta.');
            }

            $openRegister = null;

            if (! empty($payload['usar_caja_abierta'])) {
                $openRegister = $cashRegisterService->getOpenRegisterForUser($userId);

                if (! $openRegister) {
                    throw new RuntimeException('Necesitas una caja abierta para registrar este pago como salida de caja.');
                }
            }

            $payment = PagoCuentaPorPagar::query()->create([
                'cuenta_por_pagar_id' => $account->id,
                'fecha_pago' => Carbon::parse($payload['fecha_pago']),
                'monto_bs' => $amount,
                'metodo_pago_id' => $payload['metodo_pago_id'],
                'apertura_caja_id' => $openRegister?->id,
                'referencia' => $payload['referencia'],
                'registrado_por' => $userId,
            ]);

            if ($openRegister) {
                $cashRegisterService->addMovement(
                    $openRegister,
                    'egreso',
                    'pago_proveedor',
                    $amount,
                    $userId,
                    'Pago de cuenta por pagar',
                    PagoCuentaPorPagar::class,
                    $payment->id,
                );
            }

            $this->refreshBalance($account);
            $this->auditService->log($userId, 'pagos_cuentas_por_pagar', $payment->id, 'creado', 'Pago registrado por Bs ' . number_format($amount, 2, '.', '') . '.');

            return $payment->fresh(['cuentaPorPagar.proveedor', 'metodoPago', 'aperturaCaja', 'registradoPor']);
        });
    }

    public function deletePayment(PagoCuentaPorPagar $payment): void
    {
        DB::transaction(function () use ($payment) {
            $payment = PagoCuentaPorPagar::query()->with('cuentaPorPagar.pagos')->findOrFail($payment->id);

            DB::table('movimientos_caja')
                ->where('referencia_tipo', PagoCuentaPorPagar::class)
                ->where('referencia_id', $payment->id)
                ->delete();

            $account = CuentaPorPagar::query()->lockForUpdate()->findOrFail($payment->cuenta_por_pagar_id);
            $this->auditService->log((int) auth()->id(), 'pagos_cuentas_por_pagar', $payment->id, 'eliminado', 'Pago eliminado.');
            $payment->delete();
            $this->refreshBalance($account);
        });
    }

    public function refreshBalance(CuentaPorPagar $account): CuentaPorPagar
    {
        $account->loadMissing('pagos');

        $total = round((float) $account->monto_total_bs, 2);
        $paid = round((float) $account->pagos->sum('monto_bs'), 2);
        $saldo = max(round($total - $paid, 2), 0);

        $account->update([
            'saldo_bs' => $saldo,
            'estado_cuenta_por_pagar_id' => $this->resolveStateId($saldo, $total, $account->fecha_vencimiento?->toDateString()),
        ]);

        return $account->fresh(['proveedor', 'compra', 'estadoCuenta', 'pagos']);
    }

    private function resolveStateId(float $saldo, float $total, ?string $dueDate): int
    {
        $stateName = 'pendiente';

        if ($saldo <= 0) {
            $stateName = 'pagado';
        } elseif ($saldo < $total) {
            $stateName = 'parcial';
        }

        if ($saldo > 0 && $dueDate && Carbon::parse($dueDate)->isPast()) {
            $stateName = 'vencido';
        }

        return (int) EstadoCuentaPorPagar::query()->where('nombre', $stateName)->value('id');
    }
}
