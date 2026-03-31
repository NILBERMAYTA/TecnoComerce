<div class="space-y-6">
    <section class="card border border-base-300/70 bg-base-100/85 shadow-xl backdrop-blur">
        <div class="card-body gap-5 sm:gap-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">Clientes</h2>
                    <p class="mt-2 text-sm text-base-content/65 sm:text-base">Base comercial para ventas, seguimiento y control de documentos.</p>
                </div>
                @can('clientes.crear')
                    <button wire:click="openCreate" class="btn btn-primary w-full rounded-2xl shadow-lg shadow-primary/20 sm:w-auto">Nuevo cliente</button>
                @endcan
            </div>

            <div class="grid gap-3 sm:gap-4 xl:grid-cols-[minmax(0,1fr)_24rem]">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Clientes</div><div class="stat-value text-3xl">{{ $totalClientes }}</div><div class="stat-desc">registros cargados</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Con documento</div><div class="stat-value text-3xl">{{ $clientesConDocumento }}</div><div class="stat-desc">identificados</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Con telefono</div><div class="stat-value text-3xl">{{ $clientesConTelefono }}</div><div class="stat-desc">contactables</div></div></div>
                </div>
                <label class="input input-bordered flex items-center gap-3 rounded-2xl border-base-300 bg-base-100/80">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" /><circle cx="11" cy="11" r="6" /></svg>
                    <input wire:model.live.debounce.250ms="search" type="text" placeholder="Buscar cliente, documento o contacto" />
                </label>
            </div>

            @if ($showForm)
                <div class="rounded-[1.5rem] border border-primary/15 bg-primary/5 p-4 shadow-sm sm:p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"><h3 class="text-xl font-black">{{ $editing ? 'Editar cliente' : 'Nuevo cliente' }}</h3><button wire:click="cancelForm" class="btn btn-ghost rounded-2xl">Cancelar</button></div>
                    <form wire:submit="save" class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        <fieldset class="fieldset md:col-span-2 xl:col-span-3"><legend class="fieldset-legend">Nombre completo</legend><input wire:model="nombre_completo" class="input input-bordered w-full" />@error('nombre_completo')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Documento</legend><input wire:model="documento" class="input input-bordered w-full" />@error('documento')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Telefono</legend><input wire:model="telefono" class="input input-bordered w-full" />@error('telefono')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Email</legend><input wire:model="email" class="input input-bordered w-full" />@error('email')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset md:col-span-2 xl:col-span-3"><legend class="fieldset-legend">Direccion</legend><input wire:model="direccion" class="input input-bordered w-full" />@error('direccion')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset md:col-span-2 xl:col-span-3"><legend class="fieldset-legend">Descripcion</legend><textarea wire:model="descripcion" class="textarea textarea-bordered min-h-24 w-full"></textarea>@error('descripcion')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <div class="md:col-span-2 xl:col-span-3 flex justify-end"><button type="submit" class="btn btn-primary rounded-2xl shadow-lg shadow-primary/20">{{ $editing ? 'Guardar cambios' : 'Crear cliente' }}</button></div>
                    </form>
                </div>
            @endif

            <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80">
                <table class="table">
                    <thead><tr><th>Cliente</th><th>Documento</th><th>Contacto</th><th></th></tr></thead>
                    <tbody>
                        @forelse($clientes as $cliente)
                            <tr>
                                <td><div class="font-bold">{{ $cliente->nombre_completo }}</div><div class="text-sm opacity-50">{{ $cliente->descripcion ?: 'Sin descripcion' }}</div></td>
                                <td>{{ $cliente->documento ?: 'Sin documento' }}</td>
                                <td><div>{{ $cliente->email ?: 'Sin email' }}</div><div class="text-sm opacity-50">{{ $cliente->telefono ?: 'Sin telefono' }}</div></td>
                                <td class="text-right"><div class="join join-horizontal"><button wire:click="edit({{ $cliente->id }})" class="btn btn-ghost btn-xs join-item">editar</button><button wire:click="confirmDelete({{ $cliente->id }})" class="btn btn-ghost btn-xs join-item text-error">eliminar</button></div></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-base-content/55">Todavia no hay clientes registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($clientes->hasPages())
                <div class="flex justify-center">
                    {{ $clientes->links() }}
                </div>
            @endif
        </div>
    </section>
    @if ($pendingDelete)
        <dialog class="modal modal-open"><div class="modal-box rounded-[1.75rem]"><h3 class="text-xl font-black">Eliminar cliente</h3><p class="mt-3 text-base-content/65">Vas a eliminar <span class="font-semibold">{{ $pendingDelete->nombre_completo }}</span>.</p><div class="modal-action"><button wire:click="cancelDelete" class="btn btn-ghost">Cancelar</button><button wire:click="delete" class="btn btn-error">Eliminar</button></div></div></dialog>
    @endif
</div>
