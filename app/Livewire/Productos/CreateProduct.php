<?php

namespace App\Livewire\Productos;

use App\Models\CategoriaProducto;
use App\Models\Marca;
use App\Models\Producto;
use App\Services\MediaStorageService;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateProduct extends Component
{
    use WithFileUploads;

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
    public $imagen = null;
    public bool $imagen_principal = true;
    public ?string $imagen_descripcion = null;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('productos.crear'), 403);
    }

    public function save(MediaStorageService $mediaStorage)
    {
        $this->normalizeOptionalFields();

        $payload = $this->validate([
            'codigo_interno' => ['required', 'string', 'max:255', 'unique:productos,codigo_interno'],
            'codigo_barras' => ['nullable', 'string', 'max:255', 'unique:productos,codigo_barras'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'categoria_id' => ['required', 'exists:categorias_producto,id'],
            'marca_id' => ['nullable', 'exists:marcas,id'],
            'color' => ['nullable', 'string', 'max:255'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
            'requiere_serial' => ['boolean'],
            'requiere_imei' => ['boolean'],
            'activo' => ['boolean'],
            'imagen' => ['nullable', 'image', 'max:' . config('media.max_uploads.product_image_kb', 10240)],
            'imagen_principal' => ['boolean'],
            'imagen_descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        $image = $payload['imagen'] ?? null;
        $imageDescription = $payload['imagen_descripcion'] ?? null;
        $imagePrincipal = (bool) ($payload['imagen_principal'] ?? true);

        unset($payload['imagen'], $payload['imagen_principal'], $payload['imagen_descripcion']);

        $producto = Producto::query()->create($payload);

        if ($image) {
            $mediaStorage->storeProductImage($producto, $image, $imagePrincipal, $imageDescription ?: null);
        }

        $message = 'Producto creado correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');

        return redirect()->route('productos.index');
    }

    private function normalizeOptionalFields(): void
    {
        $this->codigo_interno = trim($this->codigo_interno);
        $this->nombre = trim($this->nombre);

        foreach (['codigo_barras', 'descripcion', 'color', 'imagen_descripcion'] as $field) {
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
        return view('livewire.productos.create-product', [
            'categorias' => CategoriaProducto::query()->orderBy('nombre')->get(),
            'marcas' => Marca::query()->orderBy('nombre')->get(),
        ]);
    }
}
