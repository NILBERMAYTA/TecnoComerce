<?php

namespace App\Livewire\Comisiones;

use App\Models\ComisionVendedor;
use App\Services\CommissionService;
use Livewire\Component;
use Livewire\WithPagination;

class CommissionManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';
    public int $perPage = 10;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('reportes.ver'), 403);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function markPaid(int $id, CommissionService $service): void
    {
        abort_unless(auth()->user()?->can('reportes.ver'), 403);
        $service->markAsPaid(ComisionVendedor::query()->findOrFail($id));
        $this->dispatch('toast', message: 'Comision marcada como pagada.', type: 'success');
    }

    public function markPending(int $id, CommissionService $service): void
    {
        abort_unless(auth()->user()?->can('reportes.ver'), 403);
        $service->markAsPending(ComisionVendedor::query()->findOrFail($id));
        $this->dispatch('toast', message: 'Comision devuelta a pendiente.', type: 'success');
    }

    public function render()
    {
        $query = ComisionVendedor::query()
            ->with(['ventaDetalle.venta', 'ventaDetalle.producto', 'vendedor', 'reglaComision', 'estadoComision'])
            ->when($this->status !== '', fn ($query) => $query->whereHas('estadoComision', fn ($stateQuery) => $stateQuery->where('nombre', $this->status)))
            ->when($this->search !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';

                $query->where(function ($innerQuery) use ($term) {
                    $innerQuery->whereHas('vendedor', fn ($sellerQuery) => $sellerQuery->where('name', 'like', $term))
                        ->orWhereHas('ventaDetalle.producto', fn ($productQuery) => $productQuery->where('nombre', 'like', $term))
                        ->orWhereHas('ventaDetalle.venta', fn ($saleQuery) => $saleQuery->where('id', 'like', trim($term, '%')));
                });
            })
            ->latest('fecha_calculo');

        $statsQuery = clone $query;

        return view('livewire.comisiones.commission-management', [
            'comisiones' => $query->paginate($this->perPage),
            'stats' => [
                'total' => (clone $statsQuery)->count(),
                'pendientes' => (clone $statsQuery)->whereHas('estadoComision', fn ($stateQuery) => $stateQuery->where('nombre', 'pendiente'))->count(),
                'monto_pendiente' => (float) ((clone $statsQuery)->whereHas('estadoComision', fn ($stateQuery) => $stateQuery->where('nombre', 'pendiente'))->sum('monto_comision_bs') ?: 0),
                'monto_pagado' => (float) ((clone $statsQuery)->whereHas('estadoComision', fn ($stateQuery) => $stateQuery->where('nombre', 'pagado'))->sum('monto_comision_bs') ?: 0),
            ],
        ]);
    }
}
