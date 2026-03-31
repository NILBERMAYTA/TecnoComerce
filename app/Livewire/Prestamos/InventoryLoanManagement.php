<?php

namespace App\Livewire\Prestamos;

use App\Models\Cliente;
use App\Models\EstadoPrestamo;
use App\Models\EstadoReposicion;
use App\Models\PrestamoInventario;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\TipoPrestamoInventario;
use App\Models\TipoTercero;
use App\Services\InventoryLoanService;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;
use Livewire\WithPagination;
use RuntimeException;

class InventoryLoanManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showForm = false;
    public bool $editing = false;
    public ?int $editingId = null;
    public ?int $pendingDeleteId = null;
    public ?int $tipo_prestamo_id = null;
    public ?int $tipo_tercero_id = null;
    public ?int $proveedor_id = null;
    public ?int $cliente_id = null;
    public string $nombre_tercero = '';
    public string $fecha_prestamo = '';
    public string $fecha_limite = '';
    public ?int $estado_prestamo_id = null;
    public string $observacion = '';
    public array $detalles = [];
    public int $perPage = 10;

    public function mount(InventoryLoanService $service): void
    {
        abort_unless(auth()->user()?->can('inventario.ver'), 403);
        $this->resetForm($service);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('inventario.ajustar'), 403);
        $this->resetForm(app(InventoryLoanService::class));
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        abort_unless(auth()->user()?->can('inventario.ajustar'), 403);

        $loan = PrestamoInventario::query()->with('detalles')->findOrFail($id);

        $this->editing = true;
        $this->showForm = true;
        $this->editingId = $loan->id;
        $this->tipo_prestamo_id = $loan->tipo_prestamo_id;
        $this->tipo_tercero_id = $loan->tipo_tercero_id;
        $this->proveedor_id = $loan->proveedor_id;
        $this->cliente_id = $loan->cliente_id;
        $this->nombre_tercero = $loan->nombre_tercero ?? '';
        $this->fecha_prestamo = $loan->fecha_prestamo?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i');
        $this->fecha_limite = $loan->fecha_limite?->format('Y-m-d\TH:i') ?? '';
        $this->estado_prestamo_id = $loan->estado_prestamo_id;
        $this->observacion = $loan->observacion ?? '';
        $this->detalles = $loan->detalles->map(fn ($detail) => [
            'producto_id' => $detail->producto_id,
            'cantidad' => (string) $detail->cantidad,
            'costo_referencia_bs' => $detail->costo_referencia_bs !== null ? (string) $detail->costo_referencia_bs : '',
            'estado_reposicion_id' => $detail->estado_reposicion_id,
        ])->all();
    }

    public function addDetail(): void
    {
        $this->detalles[] = $this->emptyDetail();
    }

    public function removeDetail(int $index): void
    {
        unset($this->detalles[$index]);
        $this->detalles = array_values($this->detalles);

        if ($this->detalles === []) {
            $this->detalles[] = $this->emptyDetail();
        }
    }

    public function save(InventoryLoanService $service): void
    {
        abort_unless(auth()->user()?->can('inventario.ajustar'), 403);

        [$header, $details] = $this->validateLoan($service);

        try {
            if ($this->editing && $this->editingId) {
                $service->update(PrestamoInventario::query()->findOrFail($this->editingId), $header, $details, (int) auth()->id());
                $message = 'Prestamo de inventario actualizado correctamente.';
            } else {
                $service->store($header, $details, (int) auth()->id());
                $message = 'Prestamo de inventario registrado correctamente.';
            }
        } catch (RuntimeException $exception) {
            $this->dispatch('toast', message: $exception->getMessage(), type: 'warning');
            return;
        }

        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');

        if ($this->tipo_prestamo_id !== $service->outgoingTypeId()) {
            $this->dispatch('toast', message: 'Los prestamos recibidos quedan registrados, pero el esquema actual no los convierte en lotes para FIFO.', type: 'warning');
        }

        $this->resetForm($service);
    }

    public function confirmDelete(int $id): void
    {
        abort_unless(auth()->user()?->can('inventario.ajustar'), 403);
        $this->pendingDeleteId = $id;
    }

    public function cancelDelete(): void
    {
        $this->pendingDeleteId = null;
    }

    public function delete(InventoryLoanService $service): void
    {
        abort_unless(auth()->user()?->can('inventario.ajustar'), 403);

        try {
            $service->delete(PrestamoInventario::query()->findOrFail($this->pendingDeleteId), (int) auth()->id());
        } catch (RuntimeException $exception) {
            $this->dispatch('toast', message: $exception->getMessage(), type: 'warning');
            $this->pendingDeleteId = null;
            return;
        }

        $message = 'Prestamo eliminado correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->pendingDeleteId = null;
    }

    public function cancelForm(): void
    {
        $this->resetForm(app(InventoryLoanService::class));
    }

    public function render()
    {
        $loansQuery = PrestamoInventario::query()
            ->with(['tipoPrestamo', 'tipoTercero', 'proveedor', 'cliente', 'estadoPrestamo', 'detalles.producto', 'detalles.estadoReposicion'])
            ->when($this->search !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';

                $query->where(function ($innerQuery) use ($term) {
                    $innerQuery->where('nombre_tercero', 'like', $term)
                        ->orWhere('observacion', 'like', $term)
                        ->orWhereHas('proveedor', fn ($providerQuery) => $providerQuery->where('nombre', 'like', $term))
                        ->orWhereHas('cliente', fn ($clientQuery) => $clientQuery->where('nombre_completo', 'like', $term))
                        ->orWhereHas('detalles.producto', fn ($productQuery) => $productQuery->where('nombre', 'like', $term));
                });
            })
            ->latest('fecha_prestamo');

        $statsQuery = clone $loansQuery;

        return view('livewire.prestamos.inventory-loan-management', [
            'prestamos' => $loansQuery->paginate($this->perPage),
            'tiposPrestamo' => TipoPrestamoInventario::query()->orderBy('nombre')->get(),
            'tiposTercero' => TipoTercero::query()->orderBy('nombre')->get(),
            'proveedores' => Proveedor::query()->where('activo', true)->orderBy('nombre')->get(),
            'clientes' => Cliente::query()->orderBy('nombre_completo')->get(),
            'estadosPrestamo' => EstadoPrestamo::query()->orderBy('nombre')->get(),
            'estadosReposicion' => EstadoReposicion::query()->orderBy('nombre')->get(),
            'productos' => Producto::query()->where('activo', true)->orderBy('nombre')->get(),
            'stats' => [
                'total' => (clone $statsQuery)->count(),
                'entregados' => (clone $statsQuery)->whereHas('tipoPrestamo', fn ($query) => $query->where('nombre', 'entregado'))->count(),
                'pendientes' => (clone $statsQuery)->whereHas('estadoPrestamo', fn ($query) => $query->where('nombre', 'pendiente'))->count(),
                'cerrados' => (clone $statsQuery)->whereHas('estadoPrestamo', fn ($query) => $query->where('nombre', 'cerrado'))->count(),
            ],
            'pendingDelete' => $this->pendingDeleteId ? PrestamoInventario::query()->with(['tipoPrestamo', 'proveedor', 'cliente'])->find($this->pendingDeleteId) : null,
        ]);
    }

    private function resetForm(InventoryLoanService $service): void
    {
        $this->reset(['showForm', 'editing', 'editingId', 'pendingDeleteId', 'proveedor_id', 'cliente_id', 'nombre_tercero', 'fecha_limite', 'observacion']);
        $this->tipo_prestamo_id = $service->outgoingTypeId();
        $this->tipo_tercero_id = TipoTercero::query()->where('nombre', 'cliente')->value('id');
        $this->fecha_prestamo = now()->format('Y-m-d\TH:i');
        $this->estado_prestamo_id = $service->defaultStateId();
        $this->detalles = [$this->emptyDetail()];
        $this->resetValidation();
    }

    private function validateLoan(InventoryLoanService $service): array
    {
        $details = collect($this->detalles)
            ->map(fn ($detail) => [
                'producto_id' => $detail['producto_id'] ?? null,
                'cantidad' => isset($detail['cantidad']) ? trim((string) $detail['cantidad']) : '',
                'costo_referencia_bs' => isset($detail['costo_referencia_bs']) ? trim((string) $detail['costo_referencia_bs']) : '',
                'estado_reposicion_id' => $detail['estado_reposicion_id'] ?? null,
            ])
            ->filter(fn ($detail) => $detail['producto_id'] || $detail['cantidad'] !== '' || $detail['costo_referencia_bs'] !== '')
            ->values()
            ->all();

        if ($details === []) {
            throw new RuntimeException('Debes agregar al menos un producto al prestamo.');
        }

        $validated = Validator::make([
            'tipo_prestamo_id' => $this->tipo_prestamo_id,
            'tipo_tercero_id' => $this->tipo_tercero_id,
            'proveedor_id' => $this->proveedor_id,
            'cliente_id' => $this->cliente_id,
            'nombre_tercero' => trim($this->nombre_tercero),
            'fecha_prestamo' => $this->fecha_prestamo,
            'fecha_limite' => $this->fecha_limite,
            'estado_prestamo_id' => $this->estado_prestamo_id,
            'observacion' => trim($this->observacion),
            'detalles' => $details,
        ], [
            'tipo_prestamo_id' => ['required', 'exists:tipos_prestamo_inventario,id'],
            'tipo_tercero_id' => ['required', 'exists:tipos_tercero,id'],
            'proveedor_id' => ['nullable', 'exists:proveedores,id'],
            'cliente_id' => ['nullable', 'exists:clientes,id'],
            'nombre_tercero' => ['nullable', 'string', 'max:255'],
            'fecha_prestamo' => ['required', 'date'],
            'fecha_limite' => ['nullable', 'date'],
            'estado_prestamo_id' => ['required', 'exists:estados_prestamo,id'],
            'observacion' => ['nullable', 'string'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.producto_id' => ['required', 'exists:productos,id'],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1'],
            'detalles.*.costo_referencia_bs' => ['nullable', 'numeric', 'min:0'],
            'detalles.*.estado_reposicion_id' => ['required', 'exists:estados_reposicion,id'],
        ])->validate();

        if (! $validated['proveedor_id'] && ! $validated['cliente_id'] && $validated['nombre_tercero'] === '') {
            throw new RuntimeException('Debes indicar proveedor, cliente o un nombre de tercero para el prestamo.');
        }

        $preparedDetails = array_map(fn ($detail) => [
            'producto_id' => (int) $detail['producto_id'],
            'cantidad' => (int) $detail['cantidad'],
            'costo_referencia_bs' => $detail['costo_referencia_bs'] !== '' && $detail['costo_referencia_bs'] !== null ? round((float) $detail['costo_referencia_bs'], 2) : null,
            'estado_reposicion_id' => (int) $detail['estado_reposicion_id'],
        ], $validated['detalles']);

        return [$service->buildHeaderPayload($validated), $preparedDetails];
    }

    private function emptyDetail(): array
    {
        return [
            'producto_id' => null,
            'cantidad' => '1',
            'costo_referencia_bs' => '',
            'estado_reposicion_id' => EstadoReposicion::query()->where('nombre', 'pendiente')->value('id'),
        ];
    }
}
