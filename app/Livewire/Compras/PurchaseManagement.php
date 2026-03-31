<?php

namespace App\Livewire\Compras;

use App\Models\Compra;
use App\Models\EstadoCompra;
use App\Models\Moneda;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\TipoCambio;
use App\Services\PurchaseInventoryService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;
use Livewire\WithPagination;
use RuntimeException;

class PurchaseManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showForm = false;
    public bool $editing = false;
    public ?int $editingId = null;
    public ?int $pendingDeleteId = null;
    public ?int $proveedor_id = null;
    public string $fecha_compra = '';
    public string $nro_documento = '';
    public ?int $moneda_id = null;
    public ?int $tipo_cambio_id = null;
    public string $tipo_cambio_manual = '1';
    public ?int $estado_compra_id = null;
    public string $observacion = '';
    public array $detalles = [];
    public int $perPage = 10;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('compras.ver'), 403);
        $this->resetForm();
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('compras.crear'), 403);
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        abort_unless(auth()->user()?->can('compras.editar'), 403);

        $compra = Compra::query()->with('detalles')->findOrFail($id);

        $this->editing = true;
        $this->showForm = true;
        $this->editingId = $compra->id;
        $this->proveedor_id = $compra->proveedor_id;
        $this->fecha_compra = $compra->fecha_compra?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i');
        $this->nro_documento = $compra->nro_documento ?? '';
        $this->moneda_id = $compra->moneda_id;
        $this->tipo_cambio_id = $compra->tipo_cambio_id;
        $this->tipo_cambio_manual = (string) ($compra->detalles->first()->tipo_cambio_aplicado ?? 1);
        $this->estado_compra_id = $compra->estado_compra_id;
        $this->observacion = $compra->observacion ?? '';
        $this->detalles = $compra->detalles->map(fn ($detalle) => [
            'producto_id' => $detalle->producto_id,
            'cantidad' => (string) $detalle->cantidad,
            'costo_unitario_original' => (string) $detalle->costo_unitario_original,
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

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedMonedaId($value): void
    {
        $moneda = $value ? Moneda::query()->find($value) : null;

        if ($moneda?->codigo === 'BOB') {
            $this->tipo_cambio_id = null;
            $this->tipo_cambio_manual = '1';
        }
    }

    public function updatedTipoCambioId($value): void
    {
        if (! $value) {
            return;
        }

        $tipoCambio = TipoCambio::query()->find($value);

        if ($tipoCambio) {
            $this->tipo_cambio_manual = (string) $tipoCambio->valor;
        }
    }

    public function save(PurchaseInventoryService $service): void
    {
        abort_unless(auth()->user()?->can($this->editing ? 'compras.editar' : 'compras.crear'), 403);

        [$header, $details] = $this->validatePurchase();

        try {
            if ($this->editing && $this->editingId) {
                $service->update(Compra::query()->findOrFail($this->editingId), $header, $details);
                $message = 'Compra actualizada correctamente.';
            } else {
                $service->store($header, $details, (int) auth()->id());
                $message = 'Compra registrada correctamente.';
            }
        } catch (RuntimeException $exception) {
            session()->flash('warning', $exception->getMessage());
            $this->dispatch('toast', message: $exception->getMessage(), type: 'warning');

            return;
        }

        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->resetForm();
    }

    public function confirmDelete(int $id): void
    {
        abort_unless(auth()->user()?->can('compras.eliminar'), 403);
        $this->pendingDeleteId = $id;
    }

    public function cancelDelete(): void
    {
        $this->pendingDeleteId = null;
    }

    public function delete(PurchaseInventoryService $service): void
    {
        abort_unless(auth()->user()?->can('compras.eliminar'), 403);

        try {
            $service->delete(Compra::query()->findOrFail($this->pendingDeleteId));
        } catch (RuntimeException|QueryException $exception) {
            $message = $exception instanceof RuntimeException
                ? $exception->getMessage()
                : 'No se puede eliminar la compra porque ya tiene operaciones relacionadas.';

            session()->flash('warning', $message);
            $this->dispatch('toast', message: $message, type: 'warning');
            $this->pendingDeleteId = null;

            return;
        }

        $message = 'Compra eliminada correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->pendingDeleteId = null;
    }

    public function cancelForm(): void
    {
        $this->resetForm();
    }

    public function getComputedTotalsProperty(): array
    {
        $rate = $this->resolveExchangeRate();
        $subtotalOriginal = 0.0;
        $subtotalBs = 0.0;
        $items = 0;

        foreach ($this->normalizeDetailRows() as $detail) {
            $cantidad = (float) $detail['cantidad'];
            $costo = (float) $detail['costo_unitario_original'];
            $subtotalOriginal += $cantidad * $costo;
            $subtotalBs += $cantidad * $costo * $rate;
            $items += (int) $cantidad;
        }

        return [
            'items' => $items,
            'subtotal_original' => round($subtotalOriginal, 2),
            'subtotal_bs' => round($subtotalBs, 2),
        ];
    }

    protected function resetForm(): void
    {
        $this->reset(['showForm', 'editing', 'editingId', 'pendingDeleteId', 'proveedor_id', 'nro_documento', 'moneda_id', 'tipo_cambio_id', 'observacion']);
        $this->fecha_compra = now()->format('Y-m-d\TH:i');
        $this->tipo_cambio_manual = '1';
        $this->estado_compra_id = EstadoCompra::query()->where('nombre', 'pendiente')->value('id');
        $this->detalles = [$this->emptyDetail()];
        $this->resetValidation();
    }

    public function render()
    {
        $comprasQuery = Compra::query()
            ->with(['proveedor', 'moneda', 'estadoCompra', 'detalles.producto'])
            ->when($this->search !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';

                $query->where(function ($innerQuery) use ($term) {
                    $innerQuery->where('nro_documento', 'like', $term)
                        ->orWhereHas('proveedor', fn ($providerQuery) => $providerQuery->where('nombre', 'like', $term))
                        ->orWhereHas('detalles.producto', fn ($productQuery) => $productQuery->where('nombre', 'like', $term));
                });
            })
            ->latest('fecha_compra');

        $statsQuery = clone $comprasQuery;

        return view('livewire.compras.purchase-management', [
            'compras' => $comprasQuery->paginate($this->perPage),
            'proveedores' => Proveedor::query()->where('activo', true)->orderBy('nombre')->get(),
            'monedas' => Moneda::query()->orderBy('codigo')->get(),
            'tiposCambio' => TipoCambio::query()->latest('fecha')->get(),
            'estadosCompra' => EstadoCompra::query()->orderBy('nombre')->get(),
            'productos' => Producto::query()->where('activo', true)->orderBy('nombre')->get(),
            'stats' => [
                'total' => (clone $statsQuery)->count(),
                'total_bs' => (float) ((clone $statsQuery)->sum('total_bs') ?: 0),
                'pendientes' => (clone $statsQuery)->whereHas('estadoCompra', fn ($query) => $query->where('nombre', 'pendiente'))->count(),
            ],
            'pendingDelete' => $this->pendingDeleteId ? Compra::query()->with('proveedor')->find($this->pendingDeleteId) : null,
        ]);
    }

    private function validatePurchase(): array
    {
        $details = $this->normalizeDetailRows();

        if ($details === []) {
            $this->addError('detalles', 'Debes agregar al menos un producto a la compra.');
            throw new RuntimeException('La compra necesita por lo menos un detalle.');
        }

        $data = [
            'proveedor_id' => $this->proveedor_id,
            'fecha_compra' => $this->fecha_compra,
            'nro_documento' => trim($this->nro_documento),
            'moneda_id' => $this->moneda_id,
            'tipo_cambio_id' => $this->tipo_cambio_id,
            'tipo_cambio_manual' => $this->tipo_cambio_manual,
            'estado_compra_id' => $this->estado_compra_id,
            'observacion' => trim($this->observacion),
            'detalles' => $details,
        ];

        $validated = Validator::make($data, [
            'proveedor_id' => ['required', 'exists:proveedores,id'],
            'fecha_compra' => ['required', 'date'],
            'nro_documento' => ['nullable', 'string', 'max:255'],
            'moneda_id' => ['required', 'exists:monedas,id'],
            'tipo_cambio_id' => ['nullable', 'exists:tipos_cambio,id'],
            'tipo_cambio_manual' => ['required', 'numeric', 'gt:0'],
            'estado_compra_id' => ['required', 'exists:estados_compra,id'],
            'observacion' => ['nullable', 'string'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.producto_id' => ['required', 'exists:productos,id', 'distinct'],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1'],
            'detalles.*.costo_unitario_original' => ['required', 'numeric', 'gt:0'],
        ], [
            'detalles.*.producto_id.distinct' => 'No repitas productos dentro de la misma compra.',
        ])->validate();

        $moneda = Moneda::query()->findOrFail($validated['moneda_id']);
        $exchangeRate = $this->resolveExchangeRate($moneda->codigo, $validated['tipo_cambio_manual']);

        $preparedDetails = array_map(function (array $detail) use ($exchangeRate) {
            $cantidad = (int) $detail['cantidad'];
            $costoOriginal = round((float) $detail['costo_unitario_original'], 2);
            $costoBs = round($costoOriginal * $exchangeRate, 2);

            return [
                'producto_id' => (int) $detail['producto_id'],
                'cantidad' => $cantidad,
                'costo_unitario_original' => $costoOriginal,
                'tipo_cambio_aplicado' => $exchangeRate,
                'costo_unitario_bs' => $costoBs,
                'subtotal_bs' => round($cantidad * $costoBs, 2),
            ];
        }, $validated['detalles']);

        $subtotalOriginal = round(collect($preparedDetails)->sum(fn ($detail) => $detail['cantidad'] * $detail['costo_unitario_original']), 2);
        $subtotalBs = round(collect($preparedDetails)->sum('subtotal_bs'), 2);

        return [[
            'proveedor_id' => (int) $validated['proveedor_id'],
            'fecha_compra' => Carbon::parse($validated['fecha_compra']),
            'nro_documento' => $validated['nro_documento'] !== '' ? $validated['nro_documento'] : null,
            'moneda_id' => (int) $validated['moneda_id'],
            'tipo_cambio_id' => $moneda->codigo === 'BOB' ? null : $validated['tipo_cambio_id'],
            'subtotal_original' => $subtotalOriginal,
            'subtotal_bs' => $subtotalBs,
            'descuento_bs' => 0,
            'total_bs' => $subtotalBs,
            'estado_compra_id' => (int) $validated['estado_compra_id'],
            'observacion' => $validated['observacion'] !== '' ? $validated['observacion'] : null,
        ], $preparedDetails];
    }

    private function normalizeDetailRows(): array
    {
        return collect($this->detalles)
            ->map(function ($detail) {
                return [
                    'producto_id' => $detail['producto_id'] ?? null,
                    'cantidad' => isset($detail['cantidad']) ? trim((string) $detail['cantidad']) : '',
                    'costo_unitario_original' => isset($detail['costo_unitario_original']) ? trim((string) $detail['costo_unitario_original']) : '',
                ];
            })
            ->filter(fn ($detail) => $detail['producto_id'] || $detail['cantidad'] !== '' || $detail['costo_unitario_original'] !== '')
            ->values()
            ->all();
    }

    private function resolveExchangeRate(?string $currencyCode = null, ?string $manualRate = null): float
    {
        $moneda = $currencyCode
            ? Moneda::query()->where('codigo', $currencyCode)->first()
            : ($this->moneda_id ? Moneda::query()->find($this->moneda_id) : null);

        if ($moneda?->codigo === 'BOB') {
            return 1.0;
        }

        if ($this->tipo_cambio_id) {
            $tipoCambio = TipoCambio::query()->find($this->tipo_cambio_id);

            if ($tipoCambio) {
                return (float) $tipoCambio->valor;
            }
        }

        return max((float) ($manualRate ?? $this->tipo_cambio_manual), 0.0001);
    }

    private function emptyDetail(): array
    {
        return [
            'producto_id' => null,
            'cantidad' => '1',
            'costo_unitario_original' => '',
        ];
    }
}
