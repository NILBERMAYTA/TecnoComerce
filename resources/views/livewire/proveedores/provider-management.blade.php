<div class="space-y-6">
    <section class="card border border-base-300/70 bg-base-100/85 shadow-xl backdrop-blur">
        <div class="card-body gap-5 sm:gap-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">Proveedores</h2>
                    <p class="mt-2 text-sm text-base-content/65 sm:text-base">Base comercial y fiscal para compras, cuentas por pagar y prestamos de inventario.</p>
                </div>

                @can('proveedores.crear')
                    <button wire:click="openCreate" wire:loading.attr="disabled" class="btn btn-primary w-full rounded-2xl shadow-lg shadow-primary/20 sm:w-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                        </svg>
                        Nuevo
                    </button>
                @endcan
            </div>

            <div class="grid gap-3 sm:gap-4 xl:grid-cols-[minmax(0,1fr)_24rem]">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm">
                        <div class="stat px-5 py-4">
                            <div class="stat-title">Proveedores</div>
                            <div class="stat-value text-3xl">{{ $totalProveedores }}</div>
                            <div class="stat-desc">registros cargados</div>
                        </div>
                    </div>

                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm">
                        <div class="stat px-5 py-4">
                            <div class="stat-title">Activos</div>
                            <div class="stat-value text-3xl text-success">{{ $activeProveedores }}</div>
                            <div class="stat-desc">operativos</div>
                        </div>
                    </div>

                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm">
                        <div class="stat px-5 py-4">
                            <div class="stat-title">Tipos</div>
                            <div class="stat-value text-3xl">{{ $tiposProveedor->count() }}</div>
                            <div class="stat-desc">catalogo disponible</div>
                        </div>
                    </div>
                </div>

                <label class="input input-bordered flex items-center gap-3 rounded-2xl border-base-300 bg-base-100/80">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" />
                        <circle cx="11" cy="11" r="6" />
                    </svg>
                    <input wire:model.live.debounce.500ms="search" type="text" placeholder="Buscar proveedor, NIT o contacto" />
                </label>
            </div>

            <div class="space-y-3 lg:hidden">
                @forelse ($proveedores as $proveedor)
                    <article wire:key="provider-card-{{ $proveedor->id }}" class="card border border-base-300/70 bg-base-100/90 shadow-sm">
                        <div class="card-body gap-4 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate text-lg font-bold">{{ $proveedor->nombre }}</p>
                                    <p class="truncate text-sm text-base-content/50">{{ $proveedor->nit ?: 'Sin NIT' }}</p>
                                </div>
                                <span class="badge {{ $proveedor->activo ? 'badge-success badge-soft' : 'badge-ghost' }}">
                                    {{ $proveedor->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </div>

                            <div class="grid gap-2 text-sm">
                                <p><span class="font-medium">Tipo:</span> {{ $proveedor->tipoProveedor?->nombre ?: 'Sin tipo' }}</p>
                                <p><span class="font-medium">Contacto:</span> {{ $proveedor->contacto ?: 'Sin contacto' }}</p>
                                <p class="truncate"><span class="font-medium">Email:</span> {{ $proveedor->email ?: 'Sin email' }}</p>
                                <p><span class="font-medium">Telefono:</span> {{ $proveedor->telefono ?: 'Sin telefono' }}</p>
                            </div>

                            @can('proveedores.editar')
                                <div class="join join-horizontal w-full">
                                    <button wire:click="edit({{ $proveedor->id }})" wire:loading.attr="disabled" class="btn btn-ghost btn-sm join-item flex-1">Editar</button>
                                    <button wire:click="confirmDelete({{ $proveedor->id }})" wire:loading.attr="disabled" class="btn btn-ghost btn-sm join-item flex-1 text-error">Eliminar</button>
                                </div>
                            @endcan
                        </div>
                    </article>
                @empty
                    <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100/90 p-6 text-center text-sm text-base-content/55">
                        Todavia no hay proveedores registrados.
                    </div>
                @endforelse
            </div>

            <div class="hidden overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80 lg:block">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Proveedor</th>
                            <th>Tipo y estado</th>
                            <th>Contacto</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($proveedores as $proveedor)
                            <tr wire:key="provider-row-{{ $proveedor->id }}">
                                <td>
                                    <div class="font-bold">{{ $proveedor->nombre }}</div>
                                    <div class="text-sm opacity-50">{{ $proveedor->nit ?: 'Sin NIT' }}</div>
                                </td>
                                <td>
                                    <div class="font-medium">{{ $proveedor->tipoProveedor?->nombre ?: 'Sin tipo' }}</div>
                                    <span class="badge {{ $proveedor->activo ? 'badge-success badge-soft' : 'badge-ghost' }}">
                                        {{ $proveedor->activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td>
                                    <div>{{ $proveedor->contacto ?: 'Sin contacto' }}</div>
                                    <div class="text-sm opacity-50">
                                        {{ $proveedor->email ?: 'Sin email' }}
                                        @if ($proveedor->telefono)
                                            / {{ $proveedor->telefono }}
                                        @endif
                                    </div>
                                </td>
                                <td class="text-right">
                                    @can('proveedores.editar')
                                        <div class="join join-horizontal">
                                            <button wire:click="edit({{ $proveedor->id }})" wire:loading.attr="disabled" class="btn btn-ghost btn-xs join-item">Editar</button>
                                            <button wire:click="confirmDelete({{ $proveedor->id }})" wire:loading.attr="disabled" class="btn btn-ghost btn-xs join-item text-error">Eliminar</button>
                                        </div>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-base-content/55">Todavia no hay proveedores registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($proveedores->hasPages())
                <div class="flex justify-center">
                    {{ $proveedores->links() }}
                </div>
            @endif
        </div>
    </section>

    @if ($showForm)
        <dialog class="modal modal-open">
            <div class="modal-box w-11/12 max-w-4xl rounded-[1.75rem] border border-base-300/70 p-0 shadow-2xl">
                <div class="border-b border-base-300/70 bg-base-200/45 px-5 py-4 sm:px-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-primary/70">
                                {{ $editing ? 'Editar' : 'Crear' }}
                            </p>
                            <h3 class="mt-1 text-xl font-black tracking-tight">
                                {{ $editing ? 'Editar proveedor' : 'Nuevo proveedor' }}
                            </h3>
                            <p class="mt-1 text-sm text-base-content/55">Datos comerciales, fiscales y de contacto.</p>
                        </div>

                        <button type="button" wire:click="cancelForm" class="btn btn-ghost btn-square rounded-2xl" aria-label="Cerrar modal">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <form wire:submit="save" class="grid gap-4 px-5 py-5 sm:px-6 md:grid-cols-2 xl:grid-cols-3">
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Nombre</legend>
                        <input wire:model="nombre" class="input input-bordered w-full rounded-2xl" autofocus />
                        @error('nombre') <span class="label text-error">{{ $message }}</span> @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Tipo proveedor</legend>
                        <select wire:model="tipo_proveedor_id" class="select select-bordered w-full rounded-2xl">
                            <option value="">Selecciona</option>
                            @foreach ($tiposProveedor as $tipo)
                                <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                        @error('tipo_proveedor_id') <span class="label text-error">{{ $message }}</span> @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">NIT</legend>
                        <input wire:model="nit" class="input input-bordered w-full rounded-2xl" />
                        @error('nit') <span class="label text-error">{{ $message }}</span> @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Telefono</legend>
                        <input wire:model="telefono" class="input input-bordered w-full rounded-2xl" />
                        @error('telefono') <span class="label text-error">{{ $message }}</span> @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Email</legend>
                        <input wire:model="email" type="email" class="input input-bordered w-full rounded-2xl" />
                        @error('email') <span class="label text-error">{{ $message }}</span> @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Contacto</legend>
                        <input wire:model="contacto" class="input input-bordered w-full rounded-2xl" />
                        @error('contacto') <span class="label text-error">{{ $message }}</span> @enderror
                    </fieldset>

                    <fieldset class="fieldset md:col-span-2 xl:col-span-3">
                        <legend class="fieldset-legend">Direccion</legend>
                        <input wire:model="direccion" class="input input-bordered w-full rounded-2xl" />
                        @error('direccion') <span class="label text-error">{{ $message }}</span> @enderror
                    </fieldset>

                    <fieldset class="fieldset md:col-span-2 xl:col-span-3">
                        <legend class="fieldset-legend">Descripcion</legend>
                        <textarea wire:model="descripcion" class="textarea textarea-bordered min-h-24 w-full rounded-2xl"></textarea>
                        @error('descripcion') <span class="label text-error">{{ $message }}</span> @enderror
                    </fieldset>

                    <div class="flex flex-col gap-3 md:col-span-2 sm:flex-row sm:items-center sm:justify-between xl:col-span-3">
                        <label class="label cursor-pointer justify-start gap-3 rounded-2xl border border-base-300 bg-base-100 px-4 py-3">
                            <input wire:model.live="activo" type="checkbox" class="toggle toggle-primary" />
                            <span class="font-medium">{{ $activo ? 'Activo' : 'Inactivo' }}</span>
                        </label>

                        <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                            <button type="button" wire:click="cancelForm" class="btn btn-ghost rounded-2xl">Cancelar</button>
                            <button type="submit" wire:loading.attr="disabled" wire:target="save" class="btn btn-primary rounded-2xl shadow-lg shadow-primary/20">
                                <span wire:loading.remove wire:target="save">{{ $editing ? 'Guardar cambios' : 'Crear proveedor' }}</span>
                                <span wire:loading wire:target="save" class="loading loading-spinner loading-sm"></span>
                            </button>
                        </div>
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
                <h3 class="text-xl font-black">Eliminar proveedor</h3>
                <p class="mt-3 text-base-content/65">
                    Vas a eliminar <span class="font-semibold">{{ $pendingDelete->nombre }}</span>. Si ya tiene compras, cuentas por pagar o prestamos, el sistema bloqueara la accion.
                </p>
                <div class="modal-action">
                    <button wire:click="cancelDelete" class="btn btn-ghost">Cancelar</button>
                    <button wire:click="delete" wire:loading.attr="disabled" class="btn btn-error">Eliminar</button>
                </div>
            </div>
        </dialog>
    @endif
</div>
