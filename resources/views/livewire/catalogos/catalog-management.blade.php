<div class="space-y-6">
    <section class="card border border-base-300/70 bg-base-100/85 shadow-xl backdrop-blur">
        <div class="card-body gap-5 sm:gap-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">{{ $definition['title'] }}</h2>
                    <p class="mt-2 text-sm text-base-content/65 sm:text-base">{{ $definition['description'] }}</p>
                </div>

                <button wire:click="openCreate" wire:loading.attr="disabled" class="btn btn-primary w-full rounded-2xl shadow-lg shadow-primary/20 sm:w-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                    </svg>
                    Nuevo
                </button>
            </div>

            <div class="grid gap-3 sm:gap-4 xl:grid-cols-[minmax(0,1fr)_24rem]">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm">
                        <div class="stat px-5 py-4">
                            <div class="stat-title">Registros</div>
                            <div class="stat-value text-3xl">{{ $stats['total'] }}</div>
                            <div class="stat-desc">catalogo cargado</div>
                        </div>
                    </div>

                    @if ($definition['type'] === 'active')
                        <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm">
                            <div class="stat px-5 py-4">
                                <div class="stat-title">Activos</div>
                                <div class="stat-value text-3xl text-success">{{ $stats['active'] }}</div>
                                <div class="stat-desc">habilitados en ventas</div>
                            </div>
                        </div>
                    @endif

                    @if ($definition['type'] === 'currency')
                        <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm">
                            <div class="stat px-5 py-4">
                                <div class="stat-title">Codigos</div>
                                <div class="stat-value text-3xl">{{ $stats['currency_codes'] }}</div>
                                <div class="stat-desc">monedas distintas</div>
                            </div>
                        </div>
                    @endif
                </div>

                <label class="input input-bordered flex items-center gap-3 rounded-2xl border-base-300 bg-base-100/80">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" />
                        <circle cx="11" cy="11" r="6" />
                    </svg>
                    <input wire:model.live.debounce.500ms="search" type="text" placeholder="Buscar en {{ \Illuminate\Support\Str::lower($definition['title']) }}" />
                </label>
            </div>

            <div class="space-y-3 lg:hidden">
                @forelse ($records as $record)
                    <div wire:key="catalog-card-{{ $catalog }}-{{ $record->id }}" class="card border border-base-300/70 bg-base-100/90 shadow-sm">
                        <div class="card-body gap-4 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    @if ($definition['type'] === 'currency')
                                        <p class="text-xs uppercase tracking-[0.24em] text-base-content/45">{{ $record->codigo }}</p>
                                    @endif
                                    <p class="truncate text-lg font-bold">{{ $record->nombre }}</p>
                                </div>

                                @if ($definition['type'] === 'active')
                                    <span class="badge {{ $record->activo ? 'badge-success badge-soft' : 'badge-ghost' }}">
                                        {{ $record->activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                @endif
                            </div>

                            <div class="space-y-2 text-sm">
                                @if ($definition['type'] === 'descriptive')
                                    <p class="text-base-content/65">{{ $record->descripcion ?: 'Sin descripcion registrada.' }}</p>
                                @elseif ($definition['type'] === 'currency')
                                    <p class="text-base-content/65">Simbolo: <span class="font-medium">{{ $record->simbolo ?: 'No definido' }}</span></p>
                                @else
                                    <p class="text-base-content/65">Disponible para ventas y pagos segun su estado operativo.</p>
                                @endif
                            </div>

                            <div class="join join-horizontal w-full">
                                <button wire:click="edit({{ $record->id }})" wire:loading.attr="disabled" class="btn btn-ghost btn-sm join-item flex-1">
                                    Editar
                                </button>
                                <button wire:click="confirmDelete({{ $record->id }})" wire:loading.attr="disabled" class="btn btn-ghost btn-sm join-item flex-1 text-error">
                                    Eliminar
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100/90 p-6 text-center text-sm text-base-content/55">
                        No hay registros para este catalogo.
                    </div>
                @endforelse
            </div>

            <div class="hidden overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80 lg:block">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            @if ($definition['type'] === 'currency')
                                <th>Codigo</th>
                                <th>Simbolo</th>
                            @elseif ($definition['type'] === 'active')
                                <th>Estado</th>
                            @else
                                <th>Descripcion</th>
                            @endif
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $record)
                            <tr wire:key="catalog-row-{{ $catalog }}-{{ $record->id }}">
                                <td class="font-semibold">{{ $record->nombre }}</td>
                                @if ($definition['type'] === 'currency')
                                    <td><span class="badge badge-outline">{{ $record->codigo }}</span></td>
                                    <td>{{ $record->simbolo ?: 'No definido' }}</td>
                                @elseif ($definition['type'] === 'active')
                                    <td><span class="badge {{ $record->activo ? 'badge-success badge-soft' : 'badge-ghost' }}">{{ $record->activo ? 'Activo' : 'Inactivo' }}</span></td>
                                @else
                                    <td class="max-w-xl text-base-content/65">{{ $record->descripcion ?: 'Sin descripcion registrada.' }}</td>
                                @endif
                                <td class="text-right">
                                    <div class="join join-horizontal">
                                        <button wire:click="edit({{ $record->id }})" wire:loading.attr="disabled" class="btn btn-ghost btn-xs join-item">
                                            Editar
                                        </button>
                                        <button wire:click="confirmDelete({{ $record->id }})" wire:loading.attr="disabled" class="btn btn-ghost btn-xs join-item text-error">
                                            Eliminar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-base-content/55">No hay registros para este catalogo.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($records->hasPages())
                <div class="flex justify-center">
                    {{ $records->links() }}
                </div>
            @endif
        </div>
    </section>

    @if ($showForm)
        <dialog class="modal modal-open">
            <div class="modal-box w-11/12 max-w-2xl rounded-[1.75rem] border border-base-300/70 p-0 shadow-2xl">
                <div class="border-b border-base-300/70 bg-base-200/45 px-5 py-4 sm:px-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-primary/70">
                                {{ $editing ? 'Editar' : 'Crear' }}
                            </p>
                            <h3 class="mt-1 text-xl font-black tracking-tight">
                                {{ $editing ? 'Editar registro' : 'Nuevo registro' }}
                            </h3>
                            <p class="mt-1 text-sm text-base-content/55">{{ $definition['title'] }}</p>
                        </div>

                        <button type="button" wire:click="cancelForm" class="btn btn-ghost btn-square rounded-2xl" aria-label="Cerrar modal">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <form wire:submit="save" class="space-y-4 px-5 py-5 sm:px-6">
                    @if ($definition['type'] === 'currency')
                        <div class="grid gap-4 md:grid-cols-3">
                            <fieldset class="fieldset">
                                <legend class="fieldset-legend">Codigo</legend>
                                <input wire:model="codigo" type="text" class="input input-bordered w-full rounded-2xl" placeholder="BOB" autofocus />
                                @error('codigo') <span class="label text-error">{{ $message }}</span> @enderror
                            </fieldset>

                            <fieldset class="fieldset md:col-span-2">
                                <legend class="fieldset-legend">Nombre</legend>
                                <input wire:model="nombre" type="text" class="input input-bordered w-full rounded-2xl" placeholder="Boliviano" />
                                @error('nombre') <span class="label text-error">{{ $message }}</span> @enderror
                            </fieldset>
                        </div>

                        <fieldset class="fieldset">
                            <legend class="fieldset-legend">Simbolo</legend>
                            <input wire:model="simbolo" type="text" class="input input-bordered w-full rounded-2xl" placeholder="Bs" />
                            @error('simbolo') <span class="label text-error">{{ $message }}</span> @enderror
                        </fieldset>
                    @else
                        <fieldset class="fieldset">
                            <legend class="fieldset-legend">Nombre</legend>
                            <input wire:model="nombre" type="text" class="input input-bordered w-full rounded-2xl" placeholder="Ingresa el nombre" autofocus />
                            @error('nombre') <span class="label text-error">{{ $message }}</span> @enderror
                        </fieldset>

                        @if ($definition['type'] === 'descriptive')
                            <fieldset class="fieldset">
                                <legend class="fieldset-legend">Descripcion</legend>
                                <textarea wire:model="descripcion" class="textarea textarea-bordered min-h-28 w-full rounded-2xl" placeholder="Descripcion opcional"></textarea>
                                @error('descripcion') <span class="label text-error">{{ $message }}</span> @enderror
                            </fieldset>
                        @endif

                        @if ($definition['type'] === 'active')
                            <fieldset class="fieldset">
                                <legend class="fieldset-legend">Estado</legend>
                                <label class="label cursor-pointer justify-start gap-3 rounded-2xl border border-base-300 bg-base-100 px-4 py-3">
                                    <input wire:model.live="activo" type="checkbox" class="toggle toggle-primary" />
                                    <span class="font-medium">{{ $activo ? 'Activo' : 'Inactivo' }}</span>
                                </label>
                                @error('activo') <span class="label text-error">{{ $message }}</span> @enderror
                            </fieldset>
                        @endif
                    @endif

                    <div class="modal-action mt-6">
                        <button type="button" wire:click="cancelForm" class="btn btn-ghost rounded-2xl">Cancelar</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="save" class="btn btn-primary rounded-2xl shadow-lg shadow-primary/20">
                            <span wire:loading.remove wire:target="save">{{ $editing ? 'Guardar cambios' : 'Crear registro' }}</span>
                            <span wire:loading wire:target="save" class="loading loading-spinner loading-sm"></span>
                        </button>
                    </div>
                </form>
            </div>

            <form method="dialog" class="modal-backdrop">
                <button type="button" wire:click="cancelForm">Cerrar</button>
            </form>
        </dialog>
    @endif

    @if ($pendingDelete)
        <dialog class="modal modal-open">
            <div class="modal-box rounded-[1.75rem]">
                <h3 class="text-xl font-black">Eliminar registro</h3>
                <p class="mt-3 text-base-content/65">
                    Vas a eliminar <span class="font-semibold">{{ $pendingDelete->nombre }}</span>. Si ya esta relacionado con otros modulos, el sistema bloqueara la accion.
                </p>
                <div class="modal-action">
                    <button wire:click="cancelDelete" class="btn btn-ghost">Cancelar</button>
                    <button wire:click="delete" class="btn btn-error">Eliminar</button>
                </div>
            </div>
        </dialog>
    @endif
</div>
