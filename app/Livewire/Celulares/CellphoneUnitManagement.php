<?php

namespace App\Livewire\Celulares;

use App\Models\CelularUnidad;
use App\Models\EstadoEquipo;
use App\Models\LoteInventario;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class CellphoneUnitManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showForm = false;
    public bool $editing = false;
    public ?int $editingId = null;
    public ?int $pendingDeleteId = null;
    public ?int $lote_id = null;
    public string $imei_1 = '';
    public string $imei_2 = '';
    public string $numero_serial = '';
    public string $capacidad = '';
    public string $color = '';
    public ?int $estado_equipo_id = null;
    public string $foto_caja = '';
    public string $observacion = '';
    public int $perPage = 12;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('celulares.ver'), 403);
        $this->resetForm();
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('celulares.registrar'), 403);
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        abort_unless(auth()->user()?->can('celulares.registrar'), 403);

        $unidad = CelularUnidad::query()->findOrFail($id);

        $this->editing = true;
        $this->showForm = true;
        $this->editingId = $unidad->id;
        $this->fill($unidad->only([
            'lote_id',
            'imei_1',
            'imei_2',
            'numero_serial',
            'capacidad',
            'color',
            'estado_equipo_id',
            'foto_caja',
            'observacion',
        ]));
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can('celulares.registrar'), 403);

        $payload = $this->validate([
            'lote_id' => ['required', 'exists:lotes_inventario,id'],
            'imei_1' => ['required', 'string', 'max:255', Rule::unique('celulares_unidades', 'imei_1')->ignore($this->editingId)],
            'imei_2' => ['nullable', 'string', 'max:255', Rule::unique('celulares_unidades', 'imei_2')->ignore($this->editingId)],
            'numero_serial' => ['nullable', 'string', 'max:255', Rule::unique('celulares_unidades', 'numero_serial')->ignore($this->editingId)],
            'capacidad' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:255'],
            'estado_equipo_id' => ['required', 'exists:estados_equipo,id'],
            'foto_caja' => ['nullable', 'string', 'max:255'],
            'observacion' => ['nullable', 'string', 'max:255'],
        ]);

        $lote = LoteInventario::query()->withCount('celulares')->with('producto')->findOrFail($payload['lote_id']);

        if (! $lote->producto?->requiere_imei) {
            $message = 'Solo puedes registrar unidades sobre lotes de productos que requieren IMEI.';
            $this->dispatch('toast', message: $message, type: 'warning');
            session()->flash('warning', $message);

            return;
        }

        $ocupadas = $lote->celulares_count - ($this->editing && $this->editingId ? 1 : 0);

        if ($ocupadas >= $lote->cantidad_inicial) {
            $message = 'El lote seleccionado ya no tiene cupo para registrar mas unidades.';
            $this->dispatch('toast', message: $message, type: 'warning');
            session()->flash('warning', $message);

            return;
        }

        $payload['producto_id'] = $lote->producto_id;
        $payload['imei_2'] = trim($payload['imei_2'] ?? '') !== '' ? trim($payload['imei_2']) : null;
        $payload['numero_serial'] = trim($payload['numero_serial'] ?? '') !== '' ? trim($payload['numero_serial']) : null;
        $payload['capacidad'] = trim($payload['capacidad'] ?? '') !== '' ? trim($payload['capacidad']) : null;
        $payload['color'] = trim($payload['color'] ?? '') !== '' ? trim($payload['color']) : null;
        $payload['foto_caja'] = trim($payload['foto_caja'] ?? '') !== '' ? trim($payload['foto_caja']) : null;
        $payload['observacion'] = trim($payload['observacion'] ?? '') !== '' ? trim($payload['observacion']) : null;
        $payload['imei_1'] = trim($payload['imei_1']);

        if ($this->editing && $this->editingId) {
            CelularUnidad::query()->findOrFail($this->editingId)->update($payload);
            $message = 'Unidad actualizada correctamente.';
        } else {
            CelularUnidad::query()->create($payload);
            $message = 'Unidad registrada correctamente.';
        }

        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->resetForm();
    }

    public function confirmDelete(int $id): void
    {
        abort_unless(auth()->user()?->can('celulares.registrar'), 403);
        $this->pendingDeleteId = $id;
    }

    public function cancelDelete(): void
    {
        $this->pendingDeleteId = null;
    }

    public function delete(): void
    {
        abort_unless(auth()->user()?->can('celulares.registrar'), 403);
        CelularUnidad::query()->findOrFail($this->pendingDeleteId)->delete();

        $message = 'Unidad eliminada correctamente.';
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
        $this->reset([
            'showForm',
            'editing',
            'editingId',
            'pendingDeleteId',
            'lote_id',
            'imei_1',
            'imei_2',
            'numero_serial',
            'capacidad',
            'color',
            'foto_caja',
            'observacion',
        ]);

        $this->estado_equipo_id = EstadoEquipo::query()->where('nombre', 'disponible')->value('id');
        $this->resetValidation();
    }

    public function render()
    {
        $unidadesQuery = CelularUnidad::query()
            ->with(['producto', 'lote.compraDetalle.compra', 'estadoEquipo'])
            ->when($this->search !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';

                $query->where(function ($innerQuery) use ($term) {
                    $innerQuery->where('imei_1', 'like', $term)
                        ->orWhere('imei_2', 'like', $term)
                        ->orWhere('numero_serial', 'like', $term)
                        ->orWhereHas('producto', fn ($productQuery) => $productQuery->where('nombre', 'like', $term)->orWhere('codigo_interno', 'like', $term));
                });
            })
            ->latest();

        $lots = LoteInventario::query()
            ->with(['producto', 'compraDetalle.compra'])
            ->withCount('celulares')
            ->whereHas('producto', fn ($query) => $query->where('requiere_imei', true))
            ->get()
            ->filter(function ($lote) {
                if ($this->editing && $this->lote_id === $lote->id) {
                    return true;
                }

                return $lote->celulares_count < $lote->cantidad_inicial;
            })
            ->values();

        $statsQuery = clone $unidadesQuery;

        return view('livewire.celulares.cellphone-unit-management', [
            'unidades' => $unidadesQuery->paginate($this->perPage),
            'lotesDisponibles' => $lots,
            'estadosEquipo' => EstadoEquipo::query()->orderBy('nombre')->get(),
            'stats' => [
                'total' => (clone $statsQuery)->count(),
                'disponibles' => (clone $statsQuery)->whereHas('estadoEquipo', fn ($query) => $query->where('nombre', 'disponible'))->count(),
                'vendidos' => (clone $statsQuery)->whereHas('estadoEquipo', fn ($query) => $query->where('nombre', 'vendido'))->count(),
            ],
            'pendingDelete' => $this->pendingDeleteId ? CelularUnidad::query()->with('producto')->find($this->pendingDeleteId) : null,
        ]);
    }
}
