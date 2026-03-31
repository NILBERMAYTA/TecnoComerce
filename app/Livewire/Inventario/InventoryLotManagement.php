<?php

namespace App\Livewire\Inventario;

use App\Models\AjusteInventario;
use App\Models\ConteoInventario;
use App\Models\EstadoConteoInventario;
use App\Models\LoteInventario;
use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Models\TipoAjusteInventario;
use App\Services\InventoryControlService;
use Livewire\Component;
use Livewire\WithPagination;
use RuntimeException;

class InventoryLotManagement extends Component
{
    use WithPagination;

    public string $section = 'lotes';
    public string $search = '';
    public ?int $selectedLoteId = null;
    public bool $showAdjustmentForm = false;
    public bool $showCountForm = false;
    public ?int $producto_id = null;
    public ?int $lote_id = null;
    public ?int $tipo_ajuste_inventario_id = null;
    public string $cantidad = '';
    public string $motivo = '';
    public ?int $autorizado_por = null;
    public string $conteo_nombre = '';
    public string $conteo_observacion = '';
    public array $conteo_detalles = [];
    public int $perPage = 12;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('inventario.ver'), 403);
        $this->conteo_detalles = [$this->emptyCountDetail()];
    }

    public function setSection(string $section): void
    {
        $this->section = $section;
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openLot(int $id): void
    {
        $this->selectedLoteId = $id;
    }

    public function closeLot(): void
    {
        $this->selectedLoteId = null;
    }

    public function openAdjustmentForm(): void
    {
        abort_unless(auth()->user()?->can('inventario.ajustar'), 403);
        $this->showAdjustmentForm = true;
        $this->showCountForm = false;
    }

    public function openCountForm(): void
    {
        abort_unless(auth()->user()?->can('inventario.contar'), 403);
        $this->showCountForm = true;
        $this->showAdjustmentForm = false;
    }

    public function cancelForms(): void
    {
        $this->reset(['showAdjustmentForm', 'showCountForm', 'producto_id', 'lote_id', 'tipo_ajuste_inventario_id', 'cantidad', 'motivo', 'autorizado_por', 'conteo_nombre', 'conteo_observacion']);
        $this->conteo_detalles = [$this->emptyCountDetail()];
        $this->resetValidation();
    }

    public function addCountDetail(): void
    {
        $this->conteo_detalles[] = $this->emptyCountDetail();
    }

    public function removeCountDetail(int $index): void
    {
        unset($this->conteo_detalles[$index]);
        $this->conteo_detalles = array_values($this->conteo_detalles);

        if ($this->conteo_detalles === []) {
            $this->conteo_detalles[] = $this->emptyCountDetail();
        }
    }

    public function saveAdjustment(InventoryControlService $service): void
    {
        abort_unless(auth()->user()?->can('inventario.ajustar'), 403);

        $payload = $this->validate([
            'producto_id' => ['required', 'exists:productos,id'],
            'lote_id' => ['nullable', 'exists:lotes_inventario,id'],
            'tipo_ajuste_inventario_id' => ['required', 'exists:tipos_ajuste_inventario,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'motivo' => ['required', 'string', 'max:255'],
            'autorizado_por' => ['nullable', 'exists:users,id'],
        ]);

        try {
            $service->createAdjustment([
                'producto_id' => (int) $payload['producto_id'],
                'lote_id' => $payload['lote_id'] ? (int) $payload['lote_id'] : null,
                'tipo_ajuste_inventario_id' => (int) $payload['tipo_ajuste_inventario_id'],
                'cantidad' => (int) $payload['cantidad'],
                'motivo' => $payload['motivo'],
                'autorizado_por' => $payload['autorizado_por'] ? (int) $payload['autorizado_por'] : null,
            ], (int) auth()->id());
        } catch (RuntimeException $exception) {
            session()->flash('warning', $exception->getMessage());
            $this->dispatch('toast', message: $exception->getMessage(), type: 'warning');

            return;
        }

        $message = 'Ajuste registrado correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->cancelForms();
        $this->section = 'ajustes';
    }

    public function saveCount(InventoryControlService $service): void
    {
        abort_unless(auth()->user()?->can('inventario.contar'), 403);

        $details = collect($this->conteo_detalles)
            ->map(fn ($detail) => [
                'producto_id' => $detail['producto_id'] ?? null,
                'lote_id' => $detail['lote_id'] ?? null,
                'stock_sistema' => $detail['stock_sistema'] ?? '',
                'stock_fisico' => $detail['stock_fisico'] ?? '',
                'observacion' => trim((string) ($detail['observacion'] ?? '')),
            ])
            ->filter(fn ($detail) => $detail['producto_id'] || $detail['lote_id'] || $detail['stock_sistema'] !== '' || $detail['stock_fisico'] !== '')
            ->values()
            ->all();

        $validated = validator([
            'conteo_nombre' => trim($this->conteo_nombre),
            'conteo_observacion' => trim($this->conteo_observacion),
            'conteo_detalles' => $details,
        ], [
            'conteo_nombre' => ['required', 'string', 'max:255'],
            'conteo_observacion' => ['nullable', 'string'],
            'conteo_detalles' => ['required', 'array', 'min:1'],
            'conteo_detalles.*.producto_id' => ['required', 'exists:productos,id'],
            'conteo_detalles.*.lote_id' => ['nullable', 'exists:lotes_inventario,id'],
            'conteo_detalles.*.stock_sistema' => ['required', 'integer', 'min:0'],
            'conteo_detalles.*.stock_fisico' => ['required', 'integer', 'min:0'],
            'conteo_detalles.*.observacion' => ['nullable', 'string', 'max:255'],
        ])->validate();

        $service->createCount([
            'nombre' => $validated['conteo_nombre'],
            'observacion' => $validated['conteo_observacion'] !== '' ? $validated['conteo_observacion'] : null,
        ], array_map(fn ($detail) => [
            'producto_id' => (int) $detail['producto_id'],
            'lote_id' => $detail['lote_id'] ? (int) $detail['lote_id'] : null,
            'stock_sistema' => (int) $detail['stock_sistema'],
            'stock_fisico' => (int) $detail['stock_fisico'],
            'observacion' => $detail['observacion'] !== '' ? $detail['observacion'] : null,
        ], $validated['conteo_detalles']), (int) auth()->id());

        $message = 'Conteo registrado correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->cancelForms();
        $this->section = 'conteos';
    }

    public function applyCount(int $id, InventoryControlService $service): void
    {
        abort_unless(auth()->user()?->can('inventario.contar'), 403);

        try {
            $service->applyCount(ConteoInventario::query()->with(['detalles', 'estadoConteo'])->findOrFail($id), (int) auth()->id());
        } catch (RuntimeException $exception) {
            session()->flash('warning', $exception->getMessage());
            $this->dispatch('toast', message: $exception->getMessage(), type: 'warning');

            return;
        }

        $message = 'Conteo aplicado correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
    }

    public function closeCount(int $id, InventoryControlService $service): void
    {
        abort_unless(auth()->user()?->can('inventario.contar'), 403);

        try {
            $service->closeCount(ConteoInventario::query()->with('estadoConteo')->findOrFail($id));
        } catch (RuntimeException $exception) {
            session()->flash('warning', $exception->getMessage());
            $this->dispatch('toast', message: $exception->getMessage(), type: 'warning');

            return;
        }

        $message = 'Conteo cerrado correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
    }

    public function render()
    {
        $baseLotQuery = LoteInventario::query()
            ->with(['producto', 'proveedor', 'monedaOrigen', 'estadoLote', 'compraDetalle.compra', 'celulares'])
            ->when($this->search !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';
                $query->where(function ($innerQuery) use ($term) {
                    $innerQuery
                        ->whereHas('producto', fn ($productQuery) => $productQuery->where('nombre', 'like', $term)->orWhere('codigo_interno', 'like', $term))
                        ->orWhereHas('proveedor', fn ($providerQuery) => $providerQuery->where('nombre', 'like', $term))
                        ->orWhereHas('compraDetalle.compra', fn ($purchaseQuery) => $purchaseQuery->where('nro_documento', 'like', $term));
                });
            })
            ->latest('fecha_ingreso');

        $movementQuery = MovimientoInventario::query()
            ->with(['producto', 'lote', 'tipoMovimiento', 'registradoPor'])
            ->when($this->search !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';
                $query->where(function ($innerQuery) use ($term) {
                    $innerQuery
                        ->whereHas('producto', fn ($productQuery) => $productQuery->where('nombre', 'like', $term)->orWhere('codigo_interno', 'like', $term))
                        ->orWhereHas('tipoMovimiento', fn ($typeQuery) => $typeQuery->where('nombre', 'like', $term));
                });
            })
            ->latest('fecha_movimiento');

        $adjustmentQuery = AjusteInventario::query()
            ->with(['producto', 'lote', 'tipoAjuste', 'registradoPor', 'autorizadoPor'])
            ->when($this->search !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';
                $query->where(function ($innerQuery) use ($term) {
                    $innerQuery
                        ->whereHas('producto', fn ($productQuery) => $productQuery->where('nombre', 'like', $term)->orWhere('codigo_interno', 'like', $term))
                        ->orWhere('motivo', 'like', $term);
                });
            })
            ->latest('fecha_ajuste');

        $countQuery = ConteoInventario::query()
            ->with(['estadoConteo', 'detalles'])
            ->when($this->search !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';
                $query->where('nombre', 'like', $term);
            })
            ->latest('fecha_conteo');

        $statsQuery = clone $baseLotQuery;

        return view('livewire.inventario.inventory-lot-management', [
            'lotes' => $baseLotQuery->paginate($this->perPage, pageName: 'lotesPage'),
            'movimientos' => $movementQuery->paginate($this->perPage, pageName: 'movimientosPage'),
            'ajustes' => $adjustmentQuery->paginate($this->perPage, pageName: 'ajustesPage'),
            'conteos' => $countQuery->paginate($this->perPage, pageName: 'conteosPage'),
            'productos' => Producto::query()->where('activo', true)->orderBy('nombre')->get(),
            'lotesDisponibles' => LoteInventario::query()->with('producto')->orderByDesc('fecha_ingreso')->get(),
            'tiposAjuste' => TipoAjusteInventario::query()->orderBy('nombre')->get(),
            'estadosConteo' => EstadoConteoInventario::query()->orderBy('nombre')->get(),
            'stats' => [
                'total_lotes' => (clone $statsQuery)->count(),
                'stock_disponible' => (int) ((clone $statsQuery)->sum('cantidad_disponible') ?: 0),
                'movimientos' => (clone $movementQuery)->count(),
                'ajustes' => (clone $adjustmentQuery)->count(),
                'conteos' => (clone $countQuery)->count(),
            ],
            'selectedLote' => $this->selectedLoteId
                ? LoteInventario::query()->with(['producto', 'proveedor', 'monedaOrigen', 'estadoLote', 'compraDetalle.compra', 'celulares.estadoEquipo', 'movimientos.tipoMovimiento'])->find($this->selectedLoteId)
                : null,
        ]);
    }

    private function emptyCountDetail(): array
    {
        return [
            'producto_id' => null,
            'lote_id' => null,
            'stock_sistema' => '',
            'stock_fisico' => '',
            'observacion' => '',
        ];
    }
}
