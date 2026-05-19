<?php

namespace App\Livewire\Productos;

use App\Models\Producto;
use App\Services\MediaStorageService;
use Illuminate\Database\QueryException;
use Livewire\Component;
use Livewire\WithPagination;

class ProductManagement extends Component
{
    use WithPagination;

    public string $search = '';

    public ?int $pendingDeleteId = null;

    public int $perPage = 12;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('productos.ver'), 403);
    }

    public function confirmDelete(int $productoId): void
    {
        abort_unless(auth()->user()?->can('productos.eliminar'), 403);
        $this->pendingDeleteId = $productoId;
    }

    public function cancelDelete(): void
    {
        $this->pendingDeleteId = null;
    }

    public function updatingSearch(): void
    {
        $this->perPage = 12;
        $this->resetPage();
    }

    public function loadMore(): void
    {
        $this->perPage += 12;
    }

    public function delete(MediaStorageService $mediaStorage): void
    {
        abort_unless(auth()->user()?->can('productos.eliminar'), 403);

        $producto = Producto::query()->with('imagenes')->findOrFail($this->pendingDeleteId);

        try {
            foreach ($producto->imagenes as $imagen) {
                $mediaStorage->deleteProductImage($imagen);
            }

            $producto->delete();
        } catch (QueryException) {
            $message = 'No se puede eliminar el producto porque ya esta relacionado con operaciones del sistema.';
            session()->flash('warning', $message);
            $this->dispatch('toast', message: $message, type: 'warning');
            $this->pendingDeleteId = null;

            return;
        }

        $message = 'Producto eliminado correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->pendingDeleteId = null;
    }

    public function render()
    {
        $baseQuery = Producto::query()
            ->with(['categoria', 'marca', 'imagenPrincipal'])
            ->when($this->search !== '', function ($query) {
                $term = '%'.trim($this->search).'%';

                $query->where(function ($innerQuery) use ($term) {
                    $innerQuery->where('codigo_interno', 'like', $term)
                        ->orWhere('codigo_barras', 'like', $term)
                        ->orWhere('nombre', 'like', $term)
                        ->orWhere('color', 'like', $term);
                });
            })
            ->orderBy('nombre');

        $statsQuery = clone $baseQuery;

        return view('livewire.productos.product-management', [
            'productos' => $baseQuery->paginate($this->perPage),
            'stats' => [
                'total' => (clone $statsQuery)->count(),
                'imei' => (clone $statsQuery)->where('requiere_imei', true)->count(),
                'activos' => (clone $statsQuery)->where('activo', true)->count(),
            ],
            'pendingDelete' => $this->pendingDeleteId ? Producto::query()->find($this->pendingDeleteId) : null,
        ]);
    }
}
