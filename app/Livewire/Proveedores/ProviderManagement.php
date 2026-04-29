<?php

namespace App\Livewire\Proveedores;

use App\Models\Proveedor;
use App\Models\TipoProveedor;
use Illuminate\Database\QueryException;
use Livewire\Component;
use Livewire\WithPagination;

class ProviderManagement extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showForm = false;

    public bool $editing = false;

    public ?int $editingId = null;

    public ?int $pendingDeleteId = null;

    public string $nombre = '';

    public ?int $tipo_proveedor_id = null;

    public string $nit = '';

    public string $telefono = '';

    public string $email = '';

    public string $direccion = '';

    public string $contacto = '';

    public string $descripcion = '';

    public bool $activo = true;

    public int $perPage = 10;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('proveedores.ver'), 403);
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('proveedores.crear'), 403);
        $this->resetForm();
        $this->showForm = true;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function edit(int $id): void
    {
        abort_unless(auth()->user()?->can('proveedores.editar'), 403);
        $proveedor = Proveedor::query()->findOrFail($id);
        $this->editing = true;
        $this->showForm = true;
        $this->editingId = $id;
        $this->fill($proveedor->only(['nombre', 'tipo_proveedor_id', 'nit', 'telefono', 'email', 'direccion', 'contacto', 'descripcion', 'activo']));
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can($this->editing ? 'proveedores.editar' : 'proveedores.crear'), 403);

        $payload = $this->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'tipo_proveedor_id' => ['required', 'exists:tipos_proveedor,id'],
            'nit' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'contacto' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'activo' => ['boolean'],
        ]);

        if ($this->editingId) {
            Proveedor::query()->findOrFail($this->editingId)->update($payload);
            $message = 'Proveedor actualizado correctamente.';
        } else {
            Proveedor::query()->create($payload);
            $message = 'Proveedor creado correctamente.';
        }

        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->resetForm();
        $this->resetPage();
    }

    public function confirmDelete(int $id): void
    {
        abort_unless(auth()->user()?->can('proveedores.editar'), 403);
        $this->pendingDeleteId = $id;
    }

    public function cancelDelete(): void
    {
        $this->pendingDeleteId = null;
    }

    public function delete(): void
    {
        abort_unless(auth()->user()?->can('proveedores.editar'), 403);
        $proveedor = Proveedor::query()->findOrFail($this->pendingDeleteId);

        try {
            $proveedor->delete();
        } catch (QueryException) {
            $message = 'No se puede eliminar el proveedor porque ya esta relacionado con compras u otras operaciones.';
            session()->flash('warning', $message);
            $this->dispatch('toast', message: $message, type: 'warning');
            $this->pendingDeleteId = null;

            return;
        }

        $message = 'Proveedor eliminado correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->pendingDeleteId = null;
        $this->resetPage();
    }

    public function cancelForm(): void
    {
        $this->resetForm();
    }

    protected function resetForm(): void
    {
        $this->reset(['showForm', 'editing', 'editingId', 'nombre', 'tipo_proveedor_id', 'nit', 'telefono', 'email', 'direccion', 'contacto', 'descripcion']);
        $this->activo = true;
        $this->resetValidation();
    }

    public function render()
    {
        $baseQuery = Proveedor::query();
        $proveedoresQuery = (clone $baseQuery)
            ->with('tipoProveedor')
            ->when($this->search !== '', function ($query) {
                $term = '%'.trim($this->search).'%';
                $query->where(fn ($q) => $q
                    ->where('nombre', 'like', $term)
                    ->orWhere('nit', 'like', $term)
                    ->orWhere('telefono', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('contacto', 'like', $term));
            })
            ->orderBy('nombre');

        return view('livewire.proveedores.provider-management', [
            'tiposProveedor' => TipoProveedor::query()->orderBy('nombre')->get(),
            'proveedores' => $proveedoresQuery->simplePaginate($this->perPage),
            'totalProveedores' => (clone $baseQuery)->count(),
            'activeProveedores' => (clone $baseQuery)->where('activo', true)->count(),
            'pendingDelete' => $this->pendingDeleteId ? Proveedor::query()->find($this->pendingDeleteId) : null,
        ]);
    }
}
