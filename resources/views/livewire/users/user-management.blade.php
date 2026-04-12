<div class="space-y-6">
    <section class="space-y-6">
        <div class="card border border-base-300/70 bg-base-100 shadow-md transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-xl">
            <div class="card-body gap-5 sm:gap-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:flex-wrap sm:items-start sm:justify-between">
                    <div class="max-w-2xl">
                        <h2 class="text-2xl font-black tracking-tight sm:mt-3 sm:text-3xl">Gestion de usuarios</h2>
                        <p class="mt-2 text-sm text-base-content/65 sm:text-base">
                            Consulta central de usuarios autenticados, con acceso directo a alta, edicion de perfil operativo y eliminacion controlada.
                        </p>
                    </div>

                    <a href="{{ route('usuarios.create') }}" wire:navigate class="btn btn-primary w-full rounded-2xl sm:w-auto">
                        Nuevo usuario
                    </a>
                </div>

                <div class="grid gap-3 sm:gap-4 lg:grid-cols-3">
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm">
                        <div class="stat px-5 py-4">
                            <div class="stat-title">Usuarios</div>
                            <div class="stat-value text-3xl">{{ $totalUsers }}</div>
                            <div class="stat-desc">registros totales</div>
                        </div>
                    </div>

                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm">
                        <div class="stat px-5 py-4">
                            <div class="stat-title">Activos</div>
                            <div class="stat-value text-3xl text-success">{{ $activeUsers }}</div>
                            <div class="stat-desc">con acceso operativo</div>
                        </div>
                    </div>

                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm">
                        <div class="stat px-5 py-4">
                            <div class="stat-title">Roles</div>
                            <div class="stat-value text-3xl">{{ $roles->count() }}</div>
                            <div class="stat-desc">disponibles</div>
                        </div>
                    </div>
                </div>

                <label class="input input-bordered flex items-center gap-3 rounded-2xl border-base-300 bg-base-100/80">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" />
                        <circle cx="11" cy="11" r="6" />
                    </svg>
                    <input wire:model.live.debounce.250ms="search" type="text" placeholder="Buscar usuario, correo o telefono" />
                </label>

                <div class="space-y-3 lg:hidden">
                    @forelse ($users as $user)
                        <div class="card border border-base-300/70 bg-base-100 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                            <div class="card-body gap-4 p-4">
                                <div class="flex items-start gap-3">
                                    <div class="avatar">
                                        <div class="mask mask-squircle h-12 w-12 overflow-hidden bg-primary text-primary-content">
                                            @if ($user->foto_perfil_url)
                                                <img src="{{ $user->foto_perfil_url }}" alt="{{ $user->name }}" class="h-full w-full object-cover" />
                                            @else
                                                <div class="flex h-full items-center justify-center">
                                                    <span class="text-sm font-black">{{ $user->initials() }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-lg font-bold">{{ $user->name }}</p>
                                        <p class="truncate text-sm opacity-50">{{ $user->telefono ?: 'Sin telefono' }}</p>
                                    </div>
                                </div>

                                <div class="space-y-2 text-sm">
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Rol</p>
                                        <p class="mt-1 font-medium">{{ $user->getRoleNames()->implode(', ') ?: 'Sin rol' }}</p>
                                        <span class="badge badge-ghost badge-sm mt-2">
                                            {{ $user->activo ? 'Acceso activo' : 'Acceso inactivo' }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Contacto</p>
                                        <p class="mt-1 break-all font-medium">{{ $user->email }}</p>
                                        <p class="mt-1 text-base-content/55">{{ $user->descripcion ?: 'Sin descripcion operativa' }}</p>
                                    </div>
                                </div>

                                <div class="join join-horizontal w-full">
                                    <a href="{{ route('usuarios.edit', $user) }}" wire:navigate class="btn btn-ghost btn-sm join-item flex-1">editar</a>
                                    <button wire:click="confirmDelete({{ $user->id }})" class="btn btn-ghost btn-sm join-item flex-1 text-error">eliminar</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100 p-6 text-center text-sm text-base-content/55">
                            Todavia no hay usuarios registrados.
                        </div>
                    @endforelse
                </div>

                <div class="hidden overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100 shadow-sm lg:block">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Rol y acceso</th>
                                <th>Contacto</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="avatar">
                                                <div class="mask mask-squircle h-12 w-12 overflow-hidden bg-primary text-primary-content">
                                                    @if ($user->foto_perfil_url)
                                                        <img src="{{ $user->foto_perfil_url }}" alt="{{ $user->name }}" class="h-full w-full object-cover" />
                                                    @else
                                                        <div class="flex h-full items-center justify-center">
                                                            <span class="text-sm font-black">{{ $user->initials() }}</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div>
                                                <div class="font-bold">{{ $user->name }}</div>
                                                <div class="text-sm opacity-50">{{ $user->telefono ?: 'Sin telefono' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        {{ $user->getRoleNames()->implode(', ') ?: 'Sin rol' }}
                                        <br />
                                        <span class="badge badge-ghost badge-sm">
                                            {{ $user->activo ? 'Acceso activo' : 'Acceso inactivo' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="font-medium">{{ $user->email }}</div>
                                        <div class="text-sm opacity-50">{{ $user->descripcion ?: 'Sin descripcion operativa' }}</div>
                                    </td>
                                    <td class="text-right">
                                        <div class="join join-horizontal">
                                            <a href="{{ route('usuarios.edit', $user) }}" wire:navigate class="btn btn-ghost btn-xs join-item">editar</a>
                                            <button wire:click="confirmDelete({{ $user->id }})" class="btn btn-ghost btn-xs join-item text-error">eliminar</button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-base-content/55">Todavia no hay usuarios registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="flex justify-center">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($pendingDeleteId)
        @php
            $userToDelete = $users->firstWhere('id', $pendingDeleteId);
        @endphp
        <dialog class="modal modal-open">
            <div class="modal-box rounded-[1.75rem]">
                <h3 class="text-xl font-black">Eliminar usuario</h3>
                <p class="mt-3 text-base-content/65">
                    Vas a eliminar a <span class="font-semibold">{{ $userToDelete?->name }}</span>. Esta accion quitara tambien la foto de perfil almacenada.
                </p>
                <div class="modal-action">
                    <button wire:click="cancelDelete" class="btn btn-ghost">Cancelar</button>
                    <button wire:click="deleteUser" class="btn btn-error">Eliminar</button>
                </div>
            </div>
        </dialog>
    @endif
</div>
