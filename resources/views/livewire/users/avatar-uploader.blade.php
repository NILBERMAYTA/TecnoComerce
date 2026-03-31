<div class="card border border-base-300/70 bg-base-100/75 shadow-[0_18px_45px_-28px_rgba(15,23,42,0.35)] backdrop-blur transition duration-300 hover:-translate-y-0.5 hover:shadow-[0_24px_52px_-26px_rgba(15,23,42,0.38)]">
    <div class="card-body gap-5">
        <div class="flex items-center gap-4">
            <div class="avatar avatar-placeholder">
                <div class="size-24 overflow-hidden rounded-[1.8rem] bg-primary text-primary-content shadow-lg shadow-primary/20 ring-4 ring-primary/10">
                    @if ($avatar)
                        <img src="{{ $avatar->temporaryUrl() }}" alt="Preview avatar" class="h-full w-full object-cover">
                    @elseif ($user->foto_perfil_url)
                        <img src="{{ $user->foto_perfil_url }}" alt="Foto de perfil" class="h-full w-full object-cover">
                    @else
                        <span class="text-2xl font-bold">{{ $user->initials() }}</span>
                    @endif
                </div>
            </div>
            <div>
                <div class="badge badge-secondary badge-soft">Media storage</div>
                <h3 class="mt-3 text-2xl font-bold tracking-tight">Foto de perfil</h3>
                <p class="text-sm leading-6 text-base-content/60">Se guarda el objeto en storage y en BD solo metadata y ruta.</p>
            </div>
        </div>

        @error('avatar')
            <div role="alert" class="alert alert-error alert-soft text-sm">
                <span>{{ $message }}</span>
            </div>
        @enderror

        <div class="space-y-4">
            <input type="file" wire:model="avatar" data-avatar-input="true" class="file-input file-input-bordered w-full" accept="image/*">

            <div class="flex flex-wrap gap-3">
                <button wire:click="save" wire:loading.attr="disabled" class="btn btn-primary rounded-2xl shadow-lg shadow-primary/20 transition duration-300 hover:-translate-y-0.5">
                    Guardar avatar
                </button>

                @if ($user->foto_perfil)
                    <button wire:click="remove" wire:loading.attr="disabled" class="btn btn-outline btn-error rounded-2xl transition duration-300 hover:-translate-y-0.5">
                        Eliminar
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
