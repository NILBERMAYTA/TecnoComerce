<div class="card border border-base-300/70 bg-base-100 shadow-md transition-all duration-200 hover:-translate-y-1 hover:shadow-xl">
    <div class="card-body gap-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-black tracking-tight sm:text-3xl">Nuevo producto</h2>
                <p class="mt-2 text-sm text-base-content/65 sm:text-base">Crea el registro base con identificacion, categoria, marca y trazabilidad. Las imagenes se cargan en el paso siguiente.</p>
            </div>
            <a href="{{ route('productos.index') }}" wire:navigate class="btn btn-ghost rounded-2xl">Volver</a>
        </div>

        <form wire:submit.prevent="save" class="space-y-6">
            @include('livewire.productos._form-fields')

            <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100 p-4 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:shadow-lg sm:p-5">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-black">Imagen inicial</h3>
                        <p class="text-sm text-base-content/60">Opcional. Si la subes aqui, el producto ya queda listo con portada.</p>
                    </div>
                    <span class="badge badge-soft badge-primary">1 paso</span>
                </div>

                <div class="mt-5 grid gap-4 lg:grid-cols-[0.95fr_1.05fr]">
                    <div class="space-y-3">
                        @if ($imagen)
                            <figure class="overflow-hidden rounded-box border border-base-300 bg-base-200 shadow-sm">
                                <img src="{{ $imagen->temporaryUrl() }}" alt="Preview imagen" class="h-80 w-full object-cover sm:h-96 lg:h-64 xl:h-72">
                            </figure>
                        @else
                            <div class="flex h-80 items-center justify-center rounded-box border border-dashed border-base-300 bg-base-200/60 px-6 text-center text-sm text-base-content/55 sm:h-96 lg:h-64 xl:h-72">
                                Selecciona una imagen para dejar portada desde el alta.
                            </div>
                        @endif
                    </div>

                    <div class="space-y-3">
                        <input type="file" wire:model="imagen" class="file-input file-input-bordered w-full" accept="image/*">
                        @error('imagen')
                            <div role="alert" class="alert alert-error alert-soft text-sm">
                                <span>{{ $message }}</span>
                            </div>
                        @enderror

                        <textarea wire:model="imagen_descripcion" class="textarea textarea-bordered w-full" placeholder="Descripcion opcional de la imagen"></textarea>
                        @error('imagen_descripcion') <span class="label text-error">{{ $message }}</span> @enderror

                        <label class="label cursor-pointer justify-start gap-3 rounded-2xl border border-base-300 bg-base-100 px-4 py-3">
                            <input type="checkbox" wire:model="imagen_principal" class="checkbox checkbox-primary">
                            <span>Guardar como imagen principal</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100 px-4 py-4 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:shadow-lg">
                <div class="flex justify-end">
                    <button type="submit" class="btn btn-primary rounded-2xl">Crear producto</button>
                </div>
            </div>
        </form>
    </div>
</div>
