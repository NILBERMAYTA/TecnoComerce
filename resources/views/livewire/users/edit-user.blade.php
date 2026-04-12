<div class="space-y-6">
    <div class="rounded-[2rem] border border-primary/15 bg-base-100 shadow-md">
        <div class="hero-content w-full max-w-none flex-col items-start justify-between gap-6 px-5 py-6 sm:px-6 lg:flex-row lg:items-center lg:gap-8 lg:px-8 lg:py-8">
            <div class="max-w-2xl">
                <div class="badge badge-secondary badge-soft">Edicion</div>
                <h2 class="mt-4 text-3xl font-black tracking-tight sm:text-4xl">Actualizar usuario y su perfil visual.</h2>
                <p class="mt-3 text-sm leading-6 text-base-content/65 sm:text-base sm:leading-7">
                    Ajusta datos operativos, rol, estado y foto de perfil del usuario seleccionado sin salir del flujo administrativo.
                </p>
            </div>

            <div class="stats border border-base-300/60 bg-base-100/70 shadow-sm">
                <div class="stat px-5 py-4">
                    <div class="stat-title">Estado</div>
                    <div class="stat-value text-lg {{ $activo ? 'text-success' : 'text-error' }}">{{ $activo ? 'Activo' : 'Inactivo' }}</div>
                    <div class="stat-desc">{{ $user->email }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border border-primary/15 bg-base-100 shadow-md">
        <div class="card-body gap-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-base-content/45">Usuario</p>
                    <h3 class="mt-2 text-2xl font-black">Editar datos</h3>
                </div>

                <a href="{{ route('usuarios.index') }}" wire:navigate class="btn btn-ghost w-full rounded-2xl sm:w-auto">Volver</a>
            </div>

            <form wire:submit="save" class="space-y-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Nombre</legend>
                        <input wire:model.blur="name" type="text" class="input w-full @error('name') input-error @enderror" placeholder="Nombre completo" />
                        @error('name') <p class="label text-error">{{ $message }}</p> @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Email</legend>
                        <input wire:model.blur="email" type="email" class="input w-full @error('email') input-error @enderror" placeholder="correo@tecnova.com" />
                        @error('email') <p class="label text-error">{{ $message }}</p> @enderror
                    </fieldset>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Telefono</legend>
                        <input wire:model.blur="telefono" type="text" class="input w-full @error('telefono') input-error @enderror" placeholder="70000001" />
                        @error('telefono') <p class="label text-error">{{ $message }}</p> @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Rol</legend>
                        <select wire:model="role" class="select w-full @error('role') select-error @enderror">
                            @foreach ($roles as $roleOption)
                                <option value="{{ $roleOption->name }}">{{ $roleOption->nombre ?: $roleOption->name }}</option>
                            @endforeach
                        </select>
                        @error('role') <p class="label text-error">{{ $message }}</p> @enderror
                    </fieldset>
                </div>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Descripcion</legend>
                    <textarea wire:model.blur="descripcion" class="textarea w-full @error('descripcion') textarea-error @enderror" rows="3" placeholder="Cargo, notas internas o contexto operativo"></textarea>
                    @error('descripcion') <p class="label text-error">{{ $message }}</p> @enderror
                </fieldset>

                <div class="grid gap-4 sm:grid-cols-2">
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Nueva contrasena</legend>
                        <label class="input w-full @error('password') input-error @enderror">
                            <input wire:model="password" type="password" class="grow" placeholder="Dejar vacio para mantenerla" data-password-input />
                            <button type="button" class="btn btn-ghost btn-xs btn-circle" data-password-toggle aria-label="Mostrar contrasena">
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                        </label>
                        @error('password') <p class="label text-error">{{ $message }}</p> @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Confirmar contrasena</legend>
                        <label class="input w-full">
                            <input wire:model="password_confirmation" type="password" class="grow" placeholder="Repite la nueva contrasena" data-password-input />
                            <button type="button" class="btn btn-ghost btn-xs btn-circle" data-password-toggle aria-label="Mostrar contrasena">
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                        </label>
                    </fieldset>
                </div>

                <label class="flex items-center justify-between rounded-2xl border border-base-300/70 bg-base-200/60 px-4 py-3">
                    <div>
                        <p class="font-medium">Usuario activo</p>
                        <p class="text-sm text-base-content/55">Controla el acceso general al panel.</p>
                    </div>
                    <input wire:model="activo" type="checkbox" class="toggle toggle-primary" />
                </label>

                <div class="rounded-[1.6rem] border border-base-300/70 bg-base-100 px-4 py-4 shadow-sm sm:px-5">
                    <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-center">
                        <div class="avatar">
                            <div class="size-24 overflow-hidden rounded-[1.8rem] bg-primary text-primary-content shadow-sm ring-2 ring-primary/10">
                                @if ($avatar)
                                    <img src="{{ $avatar->temporaryUrl() }}" alt="Vista previa del avatar" class="h-full w-full object-cover" />
                                @elseif ($user->foto_perfil_url)
                                    <img src="{{ $user->foto_perfil_url }}" alt="{{ $user->name }}" class="h-full w-full object-cover" />
                                @else
                                    <div class="flex h-full items-center justify-center">
                                        <span class="text-3xl font-black">{{ $user->initials() }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-base-content/45">Avatar</p>
                            <h3 class="mt-2 text-2xl font-black">Actualizar imagen</h3>
                            <p class="mt-1 text-base-content/65">Puedes arrastrar una nueva imagen o quitar la actual.</p>
                        </div>
                    </div>

                    <label class="relative mt-5 block cursor-pointer rounded-[1.75rem] border-2 border-dashed border-base-300 bg-base-200/50 p-4 sm:p-6">
                        <input wire:model="avatar" type="file" data-avatar-input="true" class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0" accept="image/*" />
                        <div class="flex flex-col items-center justify-center gap-3 text-center">
                            <div class="avatar avatar-placeholder">
                                <div class="size-14 rounded-2xl bg-base-100 text-base-content shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0-4 4m4-4 4 4" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16.5v1.125A2.625 2.625 0 0 0 6.625 20.25h10.75A2.625 2.625 0 0 0 20 17.625V16.5" />
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <p class="font-semibold">Suelta una nueva foto aqui</p>
                                <p class="mt-1 text-sm text-base-content/55">JPG, PNG o WEBP hasta {{ config('media.max_uploads.user_avatar_kb', 5120) / 1024 }} MB</p>
                            </div>
                        </div>
                    </label>
                    @error('avatar') <p class="label text-error">{{ $message }}</p> @enderror

                    @if ($user->foto_perfil)
                        <div class="mt-4 flex flex-col gap-3 sm:flex-row">
                            <button wire:click="removeAvatar" type="button" class="btn btn-outline btn-error w-full sm:w-auto">
                                Eliminar avatar
                            </button>
                        </div>
                    @endif

                    <div class="mt-4 card border border-base-300/60 bg-base-200/65 shadow-sm">
                        <div class="card-body gap-3 p-4">
                            <h4 class="font-semibold">Estado actual</h4>
                            <ul class="list text-sm text-base-content/65">
                                <li class="list-row px-0 py-1">Rol asignado: `{{ $role }}`</li>
                                <li class="list-row px-0 py-1">Avatar almacenado: `{{ $user->foto_perfil ? 'si' : 'no' }}`</li>
                                <li class="list-row px-0 py-1">Usuario activo: `{{ $activo ? 'si' : 'no' }}`</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route('usuarios.index') }}" wire:navigate class="btn btn-ghost w-full sm:w-auto">Cancelar</a>
                    <button type="submit" class="btn btn-primary w-full sm:btn-wide sm:w-auto" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="save">Guardar cambios</span>
                        <span wire:loading wire:target="save" class="loading loading-spinner loading-sm"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
