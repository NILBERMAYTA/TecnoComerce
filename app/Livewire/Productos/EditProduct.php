<?php

namespace App\Livewire\Productos;

use App\Models\CategoriaProducto;
use App\Models\Marca;
use App\Models\Producto;
use Livewire\Component;

class EditProduct extends Component
{
    public Producto $producto;

    public string $codigo_interno = '';
    public ?string $codigo_barras = null;
    public string $nombre = '';
    public ?string $descripcion = null;
    public ?string $color = null;
    public int $stock_minimo = 0;
    public ?int $categoria_id = null;
    public ?int $marca_id = null;
    public bool $requiere_serial = false;
    public bool $requiere_imei = false;
    public bool $activo = true;

    public function mount(Producto $producto): void
    {
        abort_unless(auth()->user()?->can('productos.editar'), 403);

        $this->producto = $producto;
        $this->fill($producto->only([
            'codigo_interno',
            'codigo_barras',
            'nombre',
            'descripcion',
            'color',
            'stock_minimo',
            'categoria_id',
            'marca_id',
            'requiere_serial',
            'requiere_imei',
            'activo',
        ]));
    }

    public function save(): void
    {
        $this->normalizeOptionalFields();

        $payload = $this->validate([
            'codigo_interno' => ['required', 'string', 'max:255', 'unique:productos,codigo_interno,' . $this->producto->id],
            'codigo_barras' => ['nullable', 'string', 'max:255', 'unique:productos,codigo_barras,' . $this->producto->id],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'categoria_id' => ['required', 'exists:categorias_producto,id'],
            'marca_id' => ['nullable', 'exists:marcas,id'],
            'color' => ['nullable', 'string', 'max:255'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
            'requiere_serial' => ['boolean'],
            'requiere_imei' => ['boolean'],
            'activo' => ['boolean'],
        ]);

        $this->producto->update($payload);
        $this->producto->refresh();

        $message = 'Producto actualizado correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
    }

    private function normalizeOptionalFields(): void
    {
        $this->codigo_interno = trim($this->codigo_interno);
        $this->nombre = trim($this->nombre);

        foreach (['codigo_barras', 'descripcion', 'color'] as $field) {
            $value = $this->{$field};

            if (! is_string($value)) {
                continue;
            }

            $value = trim($value);
            $this->{$field} = $value === '' ? null : $value;
        }
    }

    public function render()
    {
        return view('livewire.productos.edit-product', [
            'categorias' => CategoriaProducto::query()->orderBy('nombre')->get(),
            'marcas' => Marca::query()->orderBy('nombre')->get(),
        ]);
    }
}
