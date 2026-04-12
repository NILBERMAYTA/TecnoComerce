<div class="space-y-5">
    <div class="flex flex-col items-center gap-4 text-center">
        <div class="avatar avatar-placeholder">
            <div class="size-28 overflow-hidden rounded-[1.8rem] bg-primary text-primary-content shadow-md ring-2 ring-primary/10">
                @if ($avatar)
                    <img src="{{ $avatar->temporaryUrl() }}" alt="Preview avatar" class="h-full w-full object-cover">
                @elseif ($currentAvatarUrl)
                    <img src="{{ $currentAvatarUrl }}" alt="Foto de perfil" class="h-full w-full object-cover">
                @else
                    <span class="text-3xl font-bold">{{ $initials }}</span>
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
        <div class="flex flex-col items-center gap-3">
            <label class="btn btn-outline rounded-2xl" wire:loading.attr="disabled" wire:target="avatar">
                <span>Cambiar avatar</span>
                <input wire:model="avatar" type="file" data-avatar-input="true" class="sr-only" accept="image/*">
            </label>
        </div>

        <div class="flex flex-wrap justify-center gap-3">
            <button
                wire:click="save"
                wire:loading.attr="disabled"
                wire:target="save,avatar"
                @class([
                    'btn btn-primary rounded-2xl',
                    'btn-disabled' => ! $avatar,
                ])
                @disabled(! $avatar)
            >
                <span wire:loading.remove wire:target="save,avatar">Guardar avatar</span>
                <span wire:loading wire:target="avatar">Procesando imagen...</span>
                <span wire:loading wire:target="save">Guardando...</span>
            </button>

            @if ($user->foto_perfil)
                <button wire:click="remove" wire:loading.attr="disabled" wire:target="remove" class="btn btn-outline btn-error rounded-2xl">
                    Eliminar
                </button>
            @endif
        </div>
    </div>
</div>
