<div class="space-y-5">
    <div class="flex flex-col items-center gap-4 text-center">
        <div class="avatar avatar-placeholder">
            <div class="size-28 overflow-hidden rounded-[1.8rem] bg-primary text-primary-content shadow-lg shadow-primary/20 ring-4 ring-primary/10">
                @if ($avatar)
                    <img src="{{ $avatar->temporaryUrl() }}" alt="Preview avatar" class="h-full w-full object-cover">
                @elseif ($user->foto_perfil_url)
                    <img src="{{ $user->foto_perfil_url }}" alt="Foto de perfil" class="h-full w-full object-cover">
                @else
                    <span class="text-3xl font-bold">{{ $user->initials() }}</span>
                @endif
            </div>
        </div>
        <div>
            <h3 class="mt-3 text-2xl font-bold tracking-tight">Foto de perfil</h3>
        </div>
    </div>

    @error('avatar')
        <div role="alert" class="alert alert-error alert-soft text-sm">
            <span>{{ $message }}</span>
        </div>
    @enderror

    <div class="space-y-4">
        <div class="flex flex-col items-center gap-3 sm:items-start">
            <label class="btn btn-outline rounded-2xl">
                <span>Cambiar avatar</span>
                <input wire:model="avatar" type="file" data-avatar-input="true" class="sr-only" accept="image/*">
            </label>
        </div>

        <div class="flex flex-wrap justify-center gap-3 sm:justify-start">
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
