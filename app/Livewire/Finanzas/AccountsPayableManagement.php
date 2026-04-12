<?php

namespace App\Livewire\Finanzas;

use App\Models\Compra;
use App\Models\CuentaPorPagar;
use App\Models\MetodoPago;
use App\Models\PagoCuentaPorPagar;
use App\Models\Proveedor;
use App\Services\AccountsPayableService;
use App\Services\CashRegisterService;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;
use Livewire\WithPagination;
use RuntimeException;

class AccountsPayableManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public string $section = 'cuentas';
    public bool $showAccountForm = false;
    public bool $showPaymentForm = false;
    public bool $editing = false;
    public ?int $editingId = null;
    public ?int $paymentAccountId = null;
    public ?int $pendingDeleteAccountId = null;
    public ?int $pendingDeletePaymentId = null;
    public ?int $proveedor_id = null;
    public string $fecha_origen = '';
    public string $monto_total_bs = '';
    public string $fecha_vencimiento = '';
    public string $observacion = '';
    public string $fecha_pago = '';
    public string $monto_pago_bs = '';
    public ?int $metodo_pago_id = null;
    public string $referencia_pago = '';
    public bool $usar_caja_abierta = false;
    public int $perPage = 10;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('compras.ver'), 403);
        $this->resetAccountForm();
        $this->resetPaymentForm();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function setSection(string $section): void
    {
        if (! in_array($section, ['cuentas', 'pagos'], true)) {
            return;
        }

        $this->section = $section;
        $this->resetPage();
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('compras.crear'), 403);
        $this->resetAccountForm();
        $this->showAccountForm = true;
    }

    public function editAccount(int $id): void
    {
        abort_unless(auth()->user()?->can('compras.editar'), 403);

        $account = CuentaPorPagar::query()->findOrFail($id);

        if ($account->compra_id) {
            $this->dispatch('toast', message: 'Las cuentas nacidas desde compras se editan desde la compra origen.', type: 'warning');
            return;
        }

        $this->editing = true;
        $this->editingId = $account->id;
        $this->showAccountForm = true;
        $this->proveedor_id = $account->proveedor_id;
        $this->fecha_origen = $account->fecha_origen?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i');
        $this->monto_total_bs = (string) $account->monto_total_bs;
        $this->fecha_vencimiento = $account->fecha_vencimiento?->format('Y-m-d') ?? '';
        $this->observacion = $account->observacion ?? '';
    }

    public function saveAccount(AccountsPayableService $service): void
    {
        abort_unless(auth()->user()?->can($this->editing ? 'compras.editar' : 'compras.crear'), 403);

        $validated = Validator::make([
            'proveedor_id' => $this->proveedor_id,
            'fecha_origen' => $this->fecha_origen,
            'monto_total_bs' => $this->monto_total_bs,
            'fecha_vencimiento' => $this->fecha_vencimiento,
            'observacion' => trim($this->observacion),
        ], [
            'proveedor_id' => ['required', 'exists:proveedores,id'],
            'fecha_origen' => ['required', 'date'],
            'monto_total_bs' => ['required', 'numeric', 'gt:0'],
            'fecha_vencimiento' => ['nullable', 'date'],
            'observacion' => ['nullable', 'string'],
        ])->validate();

        $payload = [
            'proveedor_id' => (int) $validated['proveedor_id'],
            'fecha_origen' => $validated['fecha_origen'],
            'monto_total_bs' => round((float) $validated['monto_total_bs'], 2),
            'fecha_vencimiento' => $validated['fecha_vencimiento'] !== '' ? $validated['fecha_vencimiento'] : null,
            'observacion' => $validated['observacion'] !== '' ? $validated['observacion'] : null,
        ];

        try {
            if ($this->editing && $this->editingId) {
                $service->updateManual(CuentaPorPagar::query()->findOrFail($this->editingId), $payload);
                $message = 'Cuenta por pagar actualizada correctamente.';
            } else {
                $service->createManual($payload);
                $message = 'Cuenta por pagar creada correctamente.';
            }
        } catch (RuntimeException $exception) {
            $this->dispatch('toast', message: $exception->getMessage(), type: 'warning');
            return;
        }

        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->resetAccountForm();
    }

    public function confirmDeleteAccount(int $id): void
    {
        abort_unless(auth()->user()?->can('compras.eliminar'), 403);
        $this->pendingDeleteAccountId = $id;
    }

    public function deleteAccount(AccountsPayableService $service): void
    {
        abort_unless(auth()->user()?->can('compras.eliminar'), 403);

        try {
            $service->deleteManual(CuentaPorPagar::query()->findOrFail($this->pendingDeleteAccountId));
            $message = 'Cuenta por pagar eliminada correctamente.';
        } catch (RuntimeException $exception) {
            $message = $exception->getMessage();
            $this->dispatch('toast', message: $message, type: 'warning');
            $this->pendingDeleteAccountId = null;
            return;
        }

        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->pendingDeleteAccountId = null;
    }

    public function cancelDeleteAccount(): void
    {
        $this->pendingDeleteAccountId = null;
    }

    public function openPaymentForm(int $accountId): void
    {
        abort_unless(auth()->user()?->can('compras.crear'), 403);

        $account = CuentaPorPagar::query()->findOrFail($accountId);

        if ((float) $account->saldo_bs <= 0) {
            $this->dispatch('toast', message: 'La cuenta ya esta pagada.', type: 'warning');
            return;
        }

        $this->resetPaymentForm();
        $this->section = 'pagos';
        $this->showPaymentForm = true;
        $this->paymentAccountId = $account->id;
        $this->monto_pago_bs = (string) $account->saldo_bs;
    }

    public function savePayment(AccountsPayableService $service, CashRegisterService $cashRegisterService): void
    {
        abort_unless(auth()->user()?->can('compras.crear'), 403);

        $validated = Validator::make([
            'paymentAccountId' => $this->paymentAccountId,
            'fecha_pago' => $this->fecha_pago,
            'monto_bs' => $this->monto_pago_bs,
            'metodo_pago_id' => $this->metodo_pago_id,
            'referencia' => trim($this->referencia_pago),
            'usar_caja_abierta' => $this->usar_caja_abierta,
        ], [
            'paymentAccountId' => ['required', 'exists:cuentas_por_pagar,id'],
            'fecha_pago' => ['required', 'date'],
            'monto_bs' => ['required', 'numeric', 'gt:0'],
            'metodo_pago_id' => ['nullable', 'exists:metodos_pago,id'],
            'referencia' => ['nullable', 'string', 'max:255'],
            'usar_caja_abierta' => ['boolean'],
        ])->validate();

        try {
            $service->addPayment(
                CuentaPorPagar::query()->findOrFail($validated['paymentAccountId']),
                [
                    'fecha_pago' => $validated['fecha_pago'],
                    'monto_bs' => round((float) $validated['monto_bs'], 2),
                    'metodo_pago_id' => $validated['metodo_pago_id'] ? (int) $validated['metodo_pago_id'] : null,
                    'referencia' => $validated['referencia'] !== '' ? $validated['referencia'] : null,
                    'usar_caja_abierta' => (bool) $validated['usar_caja_abierta'],
                ],
                (int) auth()->id(),
                $cashRegisterService,
            );
        } catch (RuntimeException $exception) {
            $this->dispatch('toast', message: $exception->getMessage(), type: 'warning');
            return;
        }

        $message = 'Pago registrado correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->resetPaymentForm();
        $this->section = 'pagos';
    }

    public function confirmDeletePayment(int $id): void
    {
        abort_unless(auth()->user()?->can('compras.editar'), 403);
        $this->pendingDeletePaymentId = $id;
    }

    public function deletePayment(AccountsPayableService $service): void
    {
        abort_unless(auth()->user()?->can('compras.editar'), 403);

        $service->deletePayment(PagoCuentaPorPagar::query()->findOrFail($this->pendingDeletePaymentId));

        $message = 'Pago eliminado correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->pendingDeletePaymentId = null;
    }

    public function cancelDeletePayment(): void
    {
        $this->pendingDeletePaymentId = null;
    }

    public function cancelAccountForm(): void
    {
        $this->resetAccountForm();
    }

    public function cancelPaymentForm(): void
    {
        $this->resetPaymentForm();
    }

    public function render()
    {
        $cashRegisterService = app(CashRegisterService::class);

        $accountsQuery = CuentaPorPagar::query()
            ->with(['proveedor', 'compra', 'estadoCuenta', 'pagos'])
            ->where('saldo_bs', '>', 0)
            ->where(function ($query) {
                $query->whereNull('compra_id')
                    ->orWhereHas('compra.estadoCompra', fn ($purchaseStateQuery) => $purchaseStateQuery->where('nombre', '!=', 'pagado'));
            })
            ->when($this->search !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';

                $query->where(function ($innerQuery) use ($term) {
                    $innerQuery->where('observacion', 'like', $term)
                        ->orWhereHas('proveedor', fn ($providerQuery) => $providerQuery->where('nombre', 'like', $term))
                        ->orWhereHas('compra', fn ($purchaseQuery) => $purchaseQuery->where('nro_documento', 'like', $term));
                });
            })
            ->latest('fecha_origen');

        $paymentsQuery = PagoCuentaPorPagar::query()
            ->with(['cuentaPorPagar.proveedor', 'metodoPago', 'aperturaCaja', 'registradoPor'])
            ->when($this->search !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';

                $query->where('referencia', 'like', $term)
                    ->orWhereHas('cuentaPorPagar.proveedor', fn ($providerQuery) => $providerQuery->where('nombre', 'like', $term));
            })
            ->latest('fecha_pago');

        $statsQuery = clone $accountsQuery;
        $paymentStatsQuery = clone $paymentsQuery;

        return view('livewire.finanzas.accounts-payable-management', [
            'cuentas' => $accountsQuery->paginate($this->perPage, ['*'], 'cuentasPage'),
            'pagos' => $paymentsQuery->paginate($this->perPage, ['*'], 'pagosPage'),
            'proveedores' => Proveedor::query()->where('activo', true)->orderBy('nombre')->get(),
            'metodosPago' => MetodoPago::query()->where('activo', true)->orderBy('nombre')->get(),
            'stats' => [
                'cuentas' => (clone $statsQuery)->count(),
                'saldo_total' => (float) ((clone $statsQuery)->sum('saldo_bs') ?: 0),
                'vencidas' => (clone $statsQuery)->whereDate('fecha_vencimiento', '<', now()->toDateString())->where('saldo_bs', '>', 0)->count(),
                'pagado' => (float) ((clone $paymentStatsQuery)->sum('monto_bs') ?: 0),
            ],
            'selectedAccount' => $this->paymentAccountId ? CuentaPorPagar::query()->with(['proveedor', 'compra', 'estadoCuenta'])->find($this->paymentAccountId) : null,
            'pendingDeleteAccount' => $this->pendingDeleteAccountId ? CuentaPorPagar::query()->with('proveedor')->find($this->pendingDeleteAccountId) : null,
            'pendingDeletePayment' => $this->pendingDeletePaymentId ? PagoCuentaPorPagar::query()->with('cuentaPorPagar.proveedor')->find($this->pendingDeletePaymentId) : null,
            'openRegister' => $cashRegisterService->getOpenRegisterForUser((int) auth()->id()),
            'manualAccounts' => CuentaPorPagar::query()
                ->whereNull('compra_id')
                ->where('saldo_bs', '>', 0)
                ->count(),
            'linkedPurchases' => Compra::query()
                ->whereHas('estadoCompra', fn ($query) => $query->where('nombre', '!=', 'pagado'))
                ->whereHas('cuentaPorPagar', fn ($query) => $query->where('saldo_bs', '>', 0))
                ->count(),
        ]);
    }

    private function resetAccountForm(): void
    {
        $this->reset(['showAccountForm', 'editing', 'editingId', 'proveedor_id', 'monto_total_bs', 'fecha_vencimiento', 'observacion']);
        $this->fecha_origen = now()->format('Y-m-d\TH:i');
        $this->resetValidation();
    }

    private function resetPaymentForm(): void
    {
        $this->reset(['showPaymentForm', 'paymentAccountId', 'monto_pago_bs', 'metodo_pago_id', 'referencia_pago', 'usar_caja_abierta']);
        $this->fecha_pago = now()->format('Y-m-d\TH:i');
        $this->resetValidation();
    }
}
