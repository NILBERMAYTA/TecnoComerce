<?php

namespace App\Livewire\Inventario;

use App\Models\LoteInventario;
use Livewire\Component;
use Livewire\WithPagination;

class InventoryLotManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $selectedLoteId = null;
    public int $perPage = 12;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('inventario.ver'), 403);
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

    public function render()
    {
        $lotesQuery = LoteInventario::query()
            ->with(['producto', 'proveedor', 'estadoLote', 'compraDetalle.compra', 'celulares'])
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

        $statsQuery = clone $lotesQuery;

        return view('livewire.inventario.inventory-lot-management', [
            'lotes' => $lotesQuery->paginate($this->perPage),
            'stats' => [
                'total' => (clone $statsQuery)->count(),
                'disponible' => (int) ((clone $statsQuery)->sum('cantidad_disponible') ?: 0),
                'imei_pendiente' => (clone $statsQuery)->get()->filter(function ($lote) {
                    return $lote->producto?->requiere_imei && $lote->celulares->count() < $lote->cantidad_inicial;
                })->count(),
            ],
            'selectedLote' => $this->selectedLoteId
                ? LoteInventario::query()->with(['producto', 'proveedor', 'monedaOrigen', 'estadoLote', 'compraDetalle.compra', 'celulares.estadoEquipo'])->find($this->selectedLoteId)
                : null,
        ]);
    }
}
