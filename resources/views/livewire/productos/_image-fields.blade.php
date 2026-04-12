<div class="rounded-[1.5rem] border border-base-300/70 bg-base-100 p-4 shadow-sm sm:p-5">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h3 class="text-lg font-black">{{ $title ?? 'Imagen' }}</h3>
            <p class="text-sm text-base-content/60">{{ $description ?? 'Puedes adjuntar una imagen junto con los datos del producto.' }}</p>
        </div>
        @isset($badge)
            <span class="badge badge-soft badge-primary">{{ $badge }}</span>
        @endisset
    </div>

    <div class="mt-5 grid gap-4 lg:grid-cols-[0.95fr_1.05fr]">
        <div class="space-y-3">
            @if ($imagen || ! empty($fallbackImageUrl))
                <figure class="overflow-hidden rounded-box border border-base-300 bg-base-200 shadow-sm">
                    @if ($imagen)
                        <img src="{{ $imagen->temporaryUrl() }}" alt="Preview imagen" decoding="async" class="h-80 w-full object-cover sm:h-96 lg:h-64 xl:h-72">
                    @else
                        <img src="{{ $fallbackImageUrl }}" alt="Imagen actual" loading="lazy" decoding="async" class="h-80 w-full object-cover sm:h-96 lg:h-64 xl:h-72">
                    @endif
                </figure>
            @else
                <div class="flex h-80 items-center justify-center rounded-box border border-dashed border-base-300 bg-base-200/60 px-6 text-center text-sm text-base-content/55 sm:h-96 lg:h-64 xl:h-72">
                    {{ $emptyState ?? 'Selecciona una imagen para dejar portada desde el alta.' }}
                </div>
            @endif
        </div>

        <div class="space-y-3">
            <input type="file" wire:model="imagen" class="file-input file-input-bordered w-full" accept="image/*">
            <div wire:loading.flex wire:target="imagen" class="items-center gap-2 text-sm text-base-content/55">
                <span class="loading loading-spinner loading-sm"></span>
                Procesando imagen...
            </div>
            @error('imagen')
                <div role="alert" class="alert alert-error alert-soft text-sm">
                    <span>{{ $message }}</span>
                </div>
            @enderror

            <textarea wire:model.blur="imagen_descripcion" class="textarea textarea-bordered w-full" placeholder="Descripcion opcional de la imagen"></textarea>
            @error('imagen_descripcion') <span class="label text-error">{{ $message }}</span> @enderror

            <label class="label cursor-pointer justify-start gap-3 rounded-2xl border border-base-300 bg-base-100 px-4 py-3">
                <input type="checkbox" wire:model.change="imagen_principal" class="checkbox checkbox-primary">
                <span>{{ $principalLabel ?? 'Guardar como imagen principal' }}</span>
            </label>
        </div>
    </div>
</div>
