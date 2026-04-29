<?php

namespace App\Livewire\Catalogos;

use App\Models\CategoriaProducto;
use App\Models\Marca;
use App\Models\MetodoPago;
use App\Models\Moneda;
use App\Models\TipoProveedor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class CatalogManagement extends Component
{
    use WithPagination;

    public string $catalog;

    public string $search = '';

    public bool $showForm = false;

    public bool $editing = false;

    public ?int $editingId = null;

    public ?int $pendingDeleteId = null;

    public string $nombre = '';

    public string $descripcion = '';

    public bool $activo = true;

    public string $codigo = '';

    public string $simbolo = '';

    public array $definition = [];

    public int $perPage = 10;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function mount(string $catalog): void
    {
        abort_unless(auth()->user()?->can('configuracion.gestionar'), 403);

        $this->catalog = $catalog;
        $this->definition = $this->catalogDefinitions()[$catalog] ?? abort(404);
        $this->activo = true;
    }

    public function updatedCodigo(string $value): void
    {
        if ($this->definition['type'] !== 'currency') {
            return;
        }

        $this->codigo = strtoupper(substr(trim($value), 0, 10));
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        /** @var Model $record */
        $record = $this->query()->findOrFail($id);

        $this->editing = true;
        $this->showForm = true;
        $this->editingId = $record->getKey();
        $this->nombre = (string) ($record->nombre ?? '');
        $this->descripcion = (string) ($record->descripcion ?? '');
        $this->activo = (bool) ($record->activo ?? true);
        $this->codigo = (string) ($record->codigo ?? '');
        $this->simbolo = (string) ($record->simbolo ?? '');
    }

    public function cancelForm(): void
    {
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

    public function save(): void
    {
        $validated = $this->validate($this->rules(), [], $this->attributes());

        $payload = match ($this->definition['type']) {
            'currency' => [
                'codigo' => strtoupper(trim($validated['codigo'])),
                'nombre' => trim($validated['nombre']),
                'simbolo' => $validated['simbolo'] ? trim($validated['simbolo']) : null,
            ],
            'active' => [
                'nombre' => trim($validated['nombre']),
                'activo' => (bool) $validated['activo'],
            ],
            default => [
                'nombre' => trim($validated['nombre']),
                'descripcion' => $validated['descripcion'] ? trim($validated['descripcion']) : null,
            ],
        };

        /** @var Model $record */
        $record = $this->editingId
            ? $this->query()->findOrFail($this->editingId)
            : new $this->definition['model'];

        $record->fill($payload);
        $record->save();

        $message = $this->editing
            ? $this->definition['updated_message']
            : $this->definition['created_message'];

        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->resetForm();
        $this->resetPage();
    }

    public function delete(): void
    {
        /** @var Model $record */
        $record = $this->query()->findOrFail($this->pendingDeleteId);

        try {
            $record->delete();
        } catch (QueryException) {
            $message = $this->definition['blocked_delete_message'];
            session()->flash('warning', $message);
            $this->dispatch('toast', message: $message, type: 'warning');
            $this->pendingDeleteId = null;

            return;
        }

        $message = $this->definition['deleted_message'];
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->pendingDeleteId = null;
        $this->resetPage();
    }

    public function render()
    {
        $baseQuery = $this->query();
        $recordsQuery = (clone $baseQuery)
            ->when($this->search !== '', function ($query) {
                $term = '%'.trim($this->search).'%';

                $query->where(function ($innerQuery) use ($term) {
                    $innerQuery->where('nombre', 'like', $term);

                    if ($this->definition['type'] === 'currency') {
                        $innerQuery->orWhere('codigo', 'like', $term)
                            ->orWhere('simbolo', 'like', $term);
                    }

                    if ($this->definition['type'] === 'descriptive') {
                        $innerQuery->orWhere('descripcion', 'like', $term);
                    }
                });
            })
            ->orderBy($this->definition['primary_order']);

        return view('livewire.catalogos.catalog-management', [
            'records' => $recordsQuery->simplePaginate($this->perPage),
            'stats' => [
                'total' => (clone $baseQuery)->count(),
                'active' => $this->definition['type'] === 'active' ? (clone $baseQuery)->where('activo', true)->count() : null,
                'currency_codes' => $this->definition['type'] === 'currency' ? (clone $baseQuery)->distinct('codigo')->count('codigo') : null,
            ],
            'pendingDelete' => $this->pendingDeleteId ? $this->query()->find($this->pendingDeleteId) : null,
        ]);
    }

    protected function query()
    {
        return $this->definition['model']::query();
    }

    protected function rules(): array
    {
        $table = $this->definition['table'];

        return match ($this->definition['type']) {
            'currency' => [
                'codigo' => ['required', 'string', 'max:10', Rule::unique($table, 'codigo')->ignore($this->editingId)],
                'nombre' => ['required', 'string', 'max:255', Rule::unique($table, 'nombre')->ignore($this->editingId)],
                'simbolo' => 'nullable|string|max:30',
            ],
            'active' => [
                'nombre' => ['required', 'string', 'max:255', Rule::unique($table, 'nombre')->ignore($this->editingId)],
                'activo' => 'required|boolean',
            ],
            default => [
                'nombre' => ['required', 'string', 'max:255', Rule::unique($table, 'nombre')->ignore($this->editingId)],
                'descripcion' => 'nullable|string|max:255',
            ],
        };
    }

    protected function attributes(): array
    {
        return [
            'nombre' => 'nombre',
            'descripcion' => 'descripcion',
            'codigo' => 'codigo',
            'simbolo' => 'simbolo',
            'activo' => 'estado',
        ];
    }

    protected function resetForm(): void
    {
        $this->reset(['showForm', 'editing', 'editingId', 'nombre', 'descripcion', 'codigo', 'simbolo']);
        $this->activo = true;
        $this->resetValidation();
    }

    protected function catalogDefinitions(): array
    {
        return [
            'categorias-producto' => [
                'title' => 'Categorias de producto',
                'created_message' => 'La categoria fue creada correctamente.',
                'updated_message' => 'La categoria fue actualizada correctamente.',
                'deleted_message' => 'La categoria fue eliminada correctamente.',
                'blocked_delete_message' => 'No se puede eliminar la categoria porque ya esta en uso.',
                'description' => 'Base de clasificacion para productos, filtros y reportes.',
                'model' => CategoriaProducto::class,
                'table' => 'categorias_producto',
                'type' => 'descriptive',
                'primary_order' => 'nombre',
            ],
            'marcas' => [
                'title' => 'Marcas',
                'created_message' => 'La marca fue creada correctamente.',
                'updated_message' => 'La marca fue actualizada correctamente.',
                'deleted_message' => 'La marca fue eliminada correctamente.',
                'blocked_delete_message' => 'No se puede eliminar la marca porque ya esta en uso.',
                'description' => 'Catalogo comercial para asociar fabricante o linea del producto.',
                'model' => Marca::class,
                'table' => 'marcas',
                'type' => 'descriptive',
                'primary_order' => 'nombre',
            ],
            'metodos-pago' => [
                'title' => 'Metodos de pago',
                'created_message' => 'El metodo de pago fue creado correctamente.',
                'updated_message' => 'El metodo de pago fue actualizado correctamente.',
                'deleted_message' => 'El metodo de pago fue eliminado correctamente.',
                'blocked_delete_message' => 'No se puede eliminar el metodo de pago porque ya esta en uso.',
                'description' => 'Opciones disponibles para ventas, caja y cuentas por pagar.',
                'model' => MetodoPago::class,
                'table' => 'metodos_pago',
                'type' => 'active',
                'primary_order' => 'nombre',
            ],
            'tipos-proveedor' => [
                'title' => 'Tipos de proveedor',
                'created_message' => 'El tipo de proveedor fue creado correctamente.',
                'updated_message' => 'El tipo de proveedor fue actualizado correctamente.',
                'deleted_message' => 'El tipo de proveedor fue eliminado correctamente.',
                'blocked_delete_message' => 'No se puede eliminar el tipo de proveedor porque ya esta en uso.',
                'description' => 'Clasificacion operativa para compras, consignacion y mixtos.',
                'model' => TipoProveedor::class,
                'table' => 'tipos_proveedor',
                'type' => 'descriptive',
                'primary_order' => 'nombre',
            ],
            'monedas' => [
                'title' => 'Monedas',
                'created_message' => 'La moneda fue creada correctamente.',
                'updated_message' => 'La moneda fue actualizada correctamente.',
                'deleted_message' => 'La moneda fue eliminada correctamente.',
                'blocked_delete_message' => 'No se puede eliminar la moneda porque ya esta en uso.',
                'description' => 'Monedas habilitadas para compras, tipos de cambio y reportes.',
                'model' => Moneda::class,
                'table' => 'monedas',
                'type' => 'currency',
                'primary_order' => 'codigo',
            ],
        ];
    }
}
