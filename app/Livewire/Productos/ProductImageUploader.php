<?php

namespace App\Livewire\Productos;

use App\Models\Producto;
use App\Services\MediaStorageService;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductImageUploader extends Component
{
    use WithFileUploads;

    public Producto $producto;

    public $imagen;

    public bool $esPrincipal = false;

    public ?string $descripcion = null;

    public function save(MediaStorageService $mediaStorage): void
    {
        $this->validate([
            'imagen' => ['required', 'image', 'max:' . config('media.max_uploads.product_image_kb', 10240)],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'esPrincipal' => ['boolean'],
        ]);

        $mediaStorage->storeProductImage($this->producto, $this->imagen, $this->esPrincipal, $this->descripcion);

        $this->reset(['imagen', 'esPrincipal', 'descripcion']);
        $this->producto->refresh();
        $message = 'Imagen del producto guardada correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
    }

    public function render()
    {
        return view('livewire.productos.product-image-uploader', [
            'imagenes' => $this->producto->imagenes()->orderBy('orden')->get(),
        ]);
    }
}
