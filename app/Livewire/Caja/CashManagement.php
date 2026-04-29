<?php

namespace App\Livewire\Caja;

use App\Models\AperturaCaja;
use App\Models\Caja;
use App\Models\CategoriaMovimientoCaja;
use App\Services\CashRegisterService;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;
use RuntimeException;

class CashManagement extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showOpenForm = false;

    public bool $showMovementForm = false;

    public bool $showCloseForm = false;

    public bool $showCashboxForm = false;

    public ?int $caja_id = null;

    public ?int $editingCashboxId = null;

    public ?int $pendingCashboxDeleteId = null;

    public string $cashbox_nombre = '';

    public string $cashbox_descripcion = '';

    public bool $cashbox_activa = true;

    public string $monto_inicial_bs = '';

    public string $apertura_observacion = '';

    public ?int $categoria_movimiento_caja_id = null;

    public string $movimiento_monto_bs = '';

    public string $movimiento_descripcion = '';

    public string $monto_final_fisico_bs = '';

    public string $cierre_observacion = '';

    public int $perPage = 10;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('caja.movimientos.ver'), 403);
    }

    public function openOpenForm(): void
    {
        abort_unless(auth()->user()?->can('caja.abrir'), 403);
        $this->showOpenForm = true;
        $this->showMovementForm = false;
        $this->showCloseForm = false;
        $this->showCashboxForm = false;
    }

    public function openMovementForm(): void
    {
        abort_unless(auth()->user()?->can('caja.movimientos.ver'), 403);
        $this->showMovementForm = true;
        $this->showOpenForm = false;
        $this->showCloseForm = false;
        $this->showCashboxForm = false;
    }

    public function openCloseForm(): void
    {
        abort_unless(auth()->user()?->can('caja.cerrar'), 403);
        $this->showCloseForm = true;
        $this->showOpenForm = false;
        $this->showMovementForm = false;
        $this->showCashboxForm = false;
    }

    public function cancelForms(): void
    {
        $this->reset(['showOpenForm', 'showMovementForm', 'showCloseForm', 'caja_id', 'monto_inicial_bs', 'apertura_observacion', 'categoria_movimiento_caja_id', 'movimiento_monto_bs', 'movimiento_descripcion', 'monto_final_fisico_bs', 'cierre_observacion']);
        $this->resetValidation();
    }

    public function openCashboxCreate(): void
    {
        abort_unless(auth()->user()?->can('configuracion.gestionar'), 403);

        $this->resetCashboxForm();
        $this->showCashboxForm = true;
        $this->showOpenForm = false;
        $this->showMovementForm = false;
        $this->showCloseForm = false;
    }

    public function editCashbox(int $id): void
    {
        abort_unless(auth()->user()?->can('configuracion.gestionar'), 403);

        $cashbox = Caja::query()->findOrFail($id);

        $this->editingCashboxId = $cashbox->id;
        $this->cashbox_nombre = (string) $cashbox->nombre;
        $this->cashbox_descripcion = (string) ($cashbox->descripcion ?? '');
        $this->cashbox_activa = (bool) $cashbox->activa;
        $this->showCashboxForm = true;
        $this->showOpenForm = false;
        $this->showMovementForm = false;
        $this->showCloseForm = false;
    }

    public function cancelCashboxForm(): void
    {
        $this->resetCashboxForm();
    }

    public function saveCashbox(): void
    {
        abort_unless(auth()->user()?->can('configuracion.gestionar'), 403);

        $payload = $this->validate([
            'cashbox_nombre' => ['required', 'string', 'max:255', Rule::unique('cajas', 'nombre')->ignore($this->editingCashboxId)],
            'cashbox_descripcion' => ['nullable', 'string', 'max:255'],
            'cashbox_activa' => ['boolean'],
        ], [], [
            'cashbox_nombre' => 'nombre',
            'cashbox_descripcion' => 'descripcion',
            'cashbox_activa' => 'estado',
        ]);

        $cashbox = $this->editingCashboxId
            ? Caja::query()->findOrFail($this->editingCashboxId)
            : new Caja;

        $cashbox->fill([
            'nombre' => trim($payload['cashbox_nombre']),
            'descripcion' => $payload['cashbox_descripcion'] ? trim($payload['cashbox_descripcion']) : null,
            'activa' => (bool) $payload['cashbox_activa'],
        ])->save();

        $message = $this->editingCashboxId
            ? 'Caja actualizada correctamente.'
            : 'Caja creada correctamente.';

        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->resetCashboxForm();
    }

    public function confirmCashboxDelete(int $id): void
    {
        abort_unless(auth()->user()?->can('configuracion.gestionar'), 403);

        $this->pendingCashboxDeleteId = $id;
    }

    public function cancelCashboxDelete(): void
    {
        $this->pendingCashboxDeleteId = null;
    }

    public function deleteCashbox(): void
    {
        abort_unless(auth()->user()?->can('configuracion.gestionar'), 403);

        $cashbox = Caja::query()->findOrFail($this->pendingCashboxDeleteId);

        try {
            $cashbox->delete();
        } catch (QueryException) {
            $message = 'No se puede eliminar la caja porque ya tiene aperturas registradas. Puedes desactivarla.';
            session()->flash('warning', $message);
            $this->dispatch('toast', message: $message, type: 'warning');
            $this->pendingCashboxDeleteId = null;

            return;
        }

        $message = 'Caja eliminada correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->pendingCashboxDeleteId = null;
    }

    public function openCash(CashRegisterService $service): void
    {
        abort_unless(auth()->user()?->can('caja.abrir'), 403);

        $payload = $this->validate([
            'caja_id' => ['required', 'exists:cajas,id'],
            'monto_inicial_bs' => ['required', 'numeric', 'min:0'],
            'apertura_observacion' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $service->open((int) $payload['caja_id'], (int) auth()->id(), (float) $payload['monto_inicial_bs'], $payload['apertura_observacion'] ?: null);
        } catch (RuntimeException $exception) {
            session()->flash('warning', $exception->getMessage());
            $this->dispatch('toast', message: $exception->getMessage(), type: 'warning');

            return;
        }

        $message = 'Caja abierta correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->cancelForms();
    }

    public function addMovement(CashRegisterService $service): void
    {
        abort_unless(auth()->user()?->can('caja.movimientos.ver'), 403);

        $openRegister = $service->getOpenRegisterForUser((int) auth()->id());

        if (! $openRegister) {
            $message = 'Necesitas una caja abierta para registrar movimientos.';
            session()->flash('warning', $message);
            $this->dispatch('toast', message: $message, type: 'warning');

            return;
        }

        $payload = $this->validate([
            'categoria_movimiento_caja_id' => ['required', 'exists:categorias_movimiento_caja,id'],
            'movimiento_monto_bs' => ['required', 'numeric', 'gt:0'],
            'movimiento_descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        $category = CategoriaMovimientoCaja::query()->findOrFail($payload['categoria_movimiento_caja_id']);
        $movementType = $category->nombre === 'venta' ? 'ingreso' : 'egreso';

        $service->addMovement(
            $openRegister,
            $movementType,
            $category->nombre,
            (float) $payload['movimiento_monto_bs'],
            (int) auth()->id(),
            $payload['movimiento_descripcion'] ?: null,
        );

        $message = 'Movimiento registrado correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->cancelForms();
    }

    public function closeCash(CashRegisterService $service): void
    {
        abort_unless(auth()->user()?->can('caja.cerrar'), 403);

        $openRegister = $service->getOpenRegisterForUser((int) auth()->id());

        if (! $openRegister) {
            $message = 'No tienes una caja abierta para cerrar.';
            session()->flash('warning', $message);
            $this->dispatch('toast', message: $message, type: 'warning');

            return;
        }

        $payload = $this->validate([
            'monto_final_fisico_bs' => ['required', 'numeric', 'min:0'],
            'cierre_observacion' => ['nullable', 'string', 'max:255'],
        ]);

        $service->close($openRegister, (float) $payload['monto_final_fisico_bs'], $payload['cierre_observacion'] ?: null);

        $message = 'Caja cerrada correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->cancelForms();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    protected function resetCashboxForm(): void
    {
        $this->reset(['showCashboxForm', 'editingCashboxId', 'cashbox_nombre', 'cashbox_descripcion']);
        $this->cashbox_activa = true;
        $this->resetValidation();
    }

    public function render(CashRegisterService $service)
    {
        $openRegister = $service->getOpenRegisterForUser((int) auth()->id());

        $aperturasQuery = AperturaCaja::query()
            ->with(['caja', 'estadoApertura', 'movimientos.tipoMovimiento', 'movimientos.categoriaMovimiento'])
            ->where('usuario_id', auth()->id())
            ->when($this->search !== '', function ($query) {
                $term = '%'.trim($this->search).'%';

                $query->whereHas('caja', fn ($cashboxQuery) => $cashboxQuery->where('nombre', 'like', $term));
            })
            ->latest('fecha_apertura');

        $statsQuery = clone $aperturasQuery;

        return view('livewire.caja.cash-management', [
            'aperturas' => $aperturasQuery->paginate($this->perPage),
            'cajas' => Caja::query()->where('activa', true)->orderBy('nombre')->get(),
            'allCajas' => Caja::query()->withCount('aperturas')->orderByDesc('activa')->orderBy('nombre')->get(),
            'categorias' => CategoriaMovimientoCaja::query()->orderBy('nombre')->get(),
            'openRegister' => $openRegister,
            'pendingCashboxDelete' => $this->pendingCashboxDeleteId ? Caja::query()->find($this->pendingCashboxDeleteId) : null,
            'stats' => [
                'total' => (clone $statsQuery)->count(),
                'abiertas' => (clone $statsQuery)->whereHas('estadoApertura', fn ($query) => $query->where('nombre', 'abierta'))->count(),
                'movimientos' => $openRegister ? $openRegister->movimientos->count() : 0,
            ],
        ]);
    }
}
