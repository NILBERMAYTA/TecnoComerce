<div class="card bg-base-100 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:shadow-lg">
    <div class="card-body gap-5">
        <div>
            <h3 class="text-lg font-semibold">Imagenes del producto</h3>
            <p class="text-sm text-base-content/60">Cada imagen guarda ruta, disco, nombre original, mime y tamano.</p>
        </div>

        @error('imagen')
            <div role="alert" class="alert alert-error alert-soft text-sm">
                <span>{{ $message }}</span>
            </div>
        @enderror

        <div class="grid gap-4 lg:grid-cols-[0.95fr_1.05fr]">
            <div class="space-y-3">
                @if ($imagen)
                    <figure class="overflow-hidden rounded-box border border-base-300 bg-base-200">
                        <img src="{{ $imagen->temporaryUrl() }}" alt="Preview imagen" class="h-64 w-full object-cover">
                    </figure>
                @endif

                <input type="file" wire:model="imagen" class="file-input file-input-bordered w-full" accept="image/*">
                <textarea wire:model="descripcion" class="textarea textarea-bordered w-full" placeholder="Descripcion opcional"></textarea>
                <label class="label cursor-pointer justify-start gap-3">
                    <input type="checkbox" wire:model="esPrincipal" class="checkbox checkbox-primary">
                    <span>Marcar como imagen principal</span>
                </label>
                <button wire:click="save" wire:loading.attr="disabled" class="btn btn-primary">Guardar imagen</button>
            </div>

            <div class="space-y-3">
                @forelse ($imagenes as $item)
                    <div class="flex items-center gap-3 rounded-box border border-base-300 bg-base-200 p-3">
                        <div class="avatar">
                            <div class="w-16 rounded-box overflow-hidden bg-base-100">
                                @php($url = app(\App\Services\MediaStorageService::class)->productImageUrl($item))
                                @if ($url)
                                    <img src="{{ $url }}" alt="{{ $item->nombre_archivo }}" class="h-full w-full object-cover">
                                @endif
                            </div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">{{ $item->nombre_archivo }}</p>
                            <p class="truncate text-xs text-base-content/60">{{ $item->ruta_imagen }}</p>
                            <p class="text-xs text-base-content/60">{{ $item->mime_type }} · {{ number_format(($item->tamano_bytes ?? 0) / 1024, 1) }} KB</p>
                        </div>
                        @if ($item->es_principal)
                            <span class="badge badge-primary badge-soft">Principal</span>
                        @endif
                    </div>
                @empty
                    <div class="rounded-box border border-dashed border-base-300 p-6 text-sm text-base-content/60">
                        Aun no hay imagenes cargadas para este producto.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
