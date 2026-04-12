<div class="space-y-6">
    <div class="card border border-base-300/70 bg-base-100 shadow-md transition-all duration-200 hover:-translate-y-1 hover:shadow-xl">
        <div class="card-body gap-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">Editar producto</h2>
                    <p class="mt-2 text-sm text-base-content/65 sm:text-base">Actualiza datos base, trazabilidad y estado operativo.</p>
                </div>
                <a href="{{ route('productos.index') }}" wire:navigate class="btn btn-ghost rounded-2xl">Volver</a>
            </div>

            <form wire:submit.prevent="save" class="space-y-6">
                @include('livewire.productos._form-fields')
                <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100 px-4 py-4 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex justify-end">
                        <button type="submit" class="btn btn-primary rounded-2xl">Guardar cambios</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <livewire:productos.product-image-uploader :producto="$producto" :key="'producto-imagenes-'.$producto->id" />
</div>
