<?php

namespace App\Livewire\Auditoria;

use App\Models\AuditoriaEvento;
use Livewire\Component;
use Livewire\WithPagination;

class AuditManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public string $table = '';
    public string $action = '';
    public int $perPage = 15;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('reportes.ver'), 403);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedTable(): void
    {
        $this->resetPage();
    }

    public function updatedAction(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = AuditoriaEvento::query()
            ->with('usuario')
            ->when($this->table !== '', fn ($query) => $query->where('tabla_afectada', $this->table))
            ->when($this->action !== '', fn ($query) => $query->where('accion', $this->action))
            ->when($this->search !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';

                $query->where(function ($innerQuery) use ($term) {
                    $innerQuery->where('detalle', 'like', $term)
                        ->orWhere('registro_id', 'like', trim($term, '%'))
                        ->orWhereHas('usuario', fn ($userQuery) => $userQuery->where('name', 'like', $term));
                });
            })
            ->latest('fecha_evento');

        return view('livewire.auditoria.audit-management', [
            'eventos' => $query->paginate($this->perPage),
            'tablas' => AuditoriaEvento::query()->distinct()->orderBy('tabla_afectada')->pluck('tabla_afectada'),
            'acciones' => AuditoriaEvento::query()->distinct()->orderBy('accion')->pluck('accion'),
            'stats' => [
                'total' => AuditoriaEvento::query()->count(),
                'hoy' => AuditoriaEvento::query()->whereDate('fecha_evento', now()->toDateString())->count(),
                'usuarios' => AuditoriaEvento::query()->distinct('usuario_id')->count('usuario_id'),
            ],
        ]);
    }
}
