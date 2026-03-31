<?php

namespace App\Livewire\Comisiones;

use App\Models\ReglaComision;
use Illuminate\Database\QueryException;
use Livewire\Component;
use Livewire\WithPagination;

class CommissionRuleManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showForm = false;
    public bool $editing = false;
    public ?int $editingId = null;
    public ?int $pendingDeleteId = null;
    public string $nombre = '';
    public string $ganancia_min_bs = '0.00';
    public string $ganancia_max_bs = '';
    public string $porcentaje = '0.00';
    public string $vigencia_desde = '';
    public string $vigencia_hasta = '';
    public bool $activa = true;
    public int $perPage = 10;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('configuracion.gestionar'), 403);
        $this->vigencia_desde = now()->toDateString();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
        $this->vigencia_desde = now()->toDateString();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function edit(int $id): void
    {
        $regla = ReglaComision::query()->findOrFail($id);
        $this->editing = true;
        $this->showForm = true;
        $this->editingId = $id;
        $this->nombre = $regla->nombre;
        $this->ganancia_min_bs = (string) $regla->ganancia_min_bs;
        $this->ganancia_max_bs = $regla->ganancia_max_bs !== null ? (string) $regla->ganancia_max_bs : '';
        $this->porcentaje = (string) $regla->porcentaje;
        $this->vigencia_desde = optional($regla->vigencia_desde)->format('Y-m-d') ?? '';
        $this->vigencia_hasta = optional($regla->vigencia_hasta)->format('Y-m-d') ?? '';
        $this->activa = (bool) $regla->activa;
    }

    public function save(): void
    {
        $payload = $this->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'ganancia_min_bs' => ['required', 'numeric', 'min:0'],
            'ganancia_max_bs' => ['nullable', 'numeric', 'gte:ganancia_min_bs'],
            'porcentaje' => ['required', 'numeric', 'min:0', 'max:100'],
            'vigencia_desde' => ['required', 'date'],
            'vigencia_hasta' => ['nullable', 'date', 'after_or_equal:vigencia_desde'],
            'activa' => ['boolean'],
        ]);

        $payload['ganancia_max_bs'] = $payload['ganancia_max_bs'] !== '' ? $payload['ganancia_max_bs'] : null;
        $payload['vigencia_hasta'] = $payload['vigencia_hasta'] !== '' ? $payload['vigencia_hasta'] : null;

        if ($this->editingId) {
            ReglaComision::query()->findOrFail($this->editingId)->update($payload);
            $message = 'Regla de comision actualizada correctamente.';
        } else {
            ReglaComision::query()->create($payload);
            $message = 'Regla de comision creada correctamente.';
        }

        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->resetForm();
    }

    public function confirmDelete(int $id): void
    {
        $this->pendingDeleteId = $id;
    }

    public function cancelDelete(): void
    {
        $this->pendingDeleteId = null;
    }

    public function delete(): void
    {
        $regla = ReglaComision::query()->findOrFail($this->pendingDeleteId);

        try {
            $regla->delete();
        } catch (QueryException) {
            $message = 'No se puede eliminar la regla porque ya esta relacionada con comisiones calculadas.';
            session()->flash('warning', $message);
            $this->dispatch('toast', message: $message, type: 'warning');
            $this->pendingDeleteId = null;

            return;
        }

        $message = 'Regla de comision eliminada correctamente.';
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
        $this->reset(['showForm', 'editing', 'editingId', 'nombre', 'ganancia_min_bs', 'ganancia_max_bs', 'porcentaje', 'vigencia_desde', 'vigencia_hasta']);
        $this->activa = true;
        $this->resetValidation();
    }

    public function render()
    {
        $query = ReglaComision::query()
            ->when($this->search !== '', fn ($query) => $query->where('nombre', 'like', '%' . trim($this->search) . '%'))
            ->orderByDesc('vigencia_desde')
            ->orderBy('nombre');

        $statsQuery = clone $query;

        return view('livewire.comisiones.commission-rule-management', [
            'reglas' => $query->paginate($this->perPage),
            'totalReglas' => (clone $statsQuery)->count(),
            'activeReglas' => (clone $statsQuery)->where('activa', true)->count(),
            'maxPorcentaje' => (float) ((clone $statsQuery)->max('porcentaje') ?? 0),
            'pendingDelete' => $this->pendingDeleteId ? ReglaComision::query()->find($this->pendingDeleteId) : null,
        ]);
    }
}
