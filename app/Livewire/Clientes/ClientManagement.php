<?php

namespace App\Livewire\Clientes;

use App\Models\Cliente;
use Illuminate\Database\QueryException;
use Livewire\Component;
use Livewire\WithPagination;

class ClientManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showForm = false;
    public bool $editing = false;
    public ?int $editingId = null;
    public ?int $pendingDeleteId = null;
    public string $nombre_completo = '';
    public string $documento = '';
    public string $telefono = '';
    public string $email = '';
    public string $direccion = '';
    public string $descripcion = '';
    public int $perPage = 10;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('clientes.ver'), 403);
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('clientes.crear'), 403);
        $this->resetForm();
        $this->showForm = true;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function edit(int $id): void
    {
        abort_unless(auth()->user()?->can('clientes.editar'), 403);
        $cliente = Cliente::query()->findOrFail($id);
        $this->editing = true;
        $this->showForm = true;
        $this->editingId = $id;
        $this->fill($cliente->only(['nombre_completo', 'documento', 'telefono', 'email', 'direccion', 'descripcion']));
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can($this->editing ? 'clientes.editar' : 'clientes.crear'), 403);

        $payload = $this->validate([
            'nombre_completo' => ['required', 'string', 'max:255'],
            'documento' => ['nullable', 'string', 'max:255', 'unique:clientes,documento,' . $this->editingId],
            'telefono' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        if ($this->editingId) {
            Cliente::query()->findOrFail($this->editingId)->update($payload);
            $message = 'Cliente actualizado correctamente.';
        } else {
            Cliente::query()->create($payload);
            $message = 'Cliente creado correctamente.';
        }

        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->resetForm();
    }

    public function confirmDelete(int $id): void
    {
        abort_unless(auth()->user()?->can('clientes.editar'), 403);
        $this->pendingDeleteId = $id;
    }

    public function cancelDelete(): void
    {
        $this->pendingDeleteId = null;
    }

    public function delete(): void
    {
        abort_unless(auth()->user()?->can('clientes.editar'), 403);
        $cliente = Cliente::query()->findOrFail($this->pendingDeleteId);

        try {
            $cliente->delete();
        } catch (QueryException) {
            $message = 'No se puede eliminar el cliente porque ya esta relacionado con ventas u otras operaciones.';
            session()->flash('warning', $message);
            $this->dispatch('toast', message: $message, type: 'warning');
            $this->pendingDeleteId = null;

            return;
        }

        $message = 'Cliente eliminado correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->pendingDeleteId = null;
    }

    public function cancelForm(): void
    {
        $this->resetForm();
    }

    protected function resetForm(): void
    {
        $this->reset(['showForm', 'editing', 'editingId', 'nombre_completo', 'documento', 'telefono', 'email', 'direccion', 'descripcion']);
        $this->resetValidation();
    }

    public function render()
    {
        $query = Cliente::query()
            ->when($this->search !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';
                $query->where(fn ($q) => $q
                    ->where('nombre_completo', 'like', $term)
                    ->orWhere('documento', 'like', $term)
                    ->orWhere('telefono', 'like', $term)
                    ->orWhere('email', 'like', $term));
            })
            ->orderBy('nombre_completo');

        $statsQuery = clone $query;

        return view('livewire.clientes.client-management', [
            'clientes' => $query->paginate($this->perPage),
            'totalClientes' => (clone $statsQuery)->count(),
            'clientesConDocumento' => (clone $statsQuery)->whereNotNull('documento')->count(),
            'clientesConTelefono' => (clone $statsQuery)->whereNotNull('telefono')->count(),
            'pendingDelete' => $this->pendingDeleteId ? Cliente::query()->find($this->pendingDeleteId) : null,
        ]);
    }
}
