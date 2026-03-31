<div class="space-y-6">
    <section class="card border border-base-300/70 bg-base-100/85 shadow-xl backdrop-blur">
        <div class="card-body gap-5 sm:gap-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">Celulares / unidades IMEI</h2>
                    <p class="mt-2 text-sm text-base-content/65 sm:text-base">Registro individual de equipos comprados por lote, con control de IMEI, serial y estado operativo.</p>
                </div>
                @can('celulares.registrar')
                    <button wire:click="openCreate" class="btn btn-primary w-full rounded-2xl shadow-lg shadow-primary/20 sm:w-auto">Registrar unidad</button>
                @endcan
            </div>

            <div class="grid gap-3 sm:gap-4 xl:grid-cols-[minmax(0,1fr)_24rem]">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Unidades</div><div class="stat-value text-3xl">{{ $stats['total'] }}</div><div class="stat-desc">equipos registrados</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Disponibles</div><div class="stat-value text-3xl text-success">{{ $stats['disponibles'] }}</div><div class="stat-desc">listos para venta</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Vendidos</div><div class="stat-value text-3xl">{{ $stats['vendidos'] }}</div><div class="stat-desc">salidos del inventario</div></div></div>
                </div>
                <label class="input input-bordered flex items-center gap-3 rounded-2xl border-base-300 bg-base-100/80">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" /><circle cx="11" cy="11" r="6" /></svg>
                    <input wire:model.live.debounce.250ms="search" type="text" placeholder="Buscar IMEI, serial o producto" />
                </label>
            </div>

            @if ($showForm)
                <div class="rounded-[1.5rem] border border-primary/15 bg-primary/5 p-4 shadow-sm sm:p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <h3 class="text-xl font-black">{{ $editing ? 'Editar unidad' : 'Registrar unidad' }}</h3>
                        <button wire:click="cancelForm" class="btn btn-ghost rounded-2xl">Cancelar</button>
                    </div>
                    <form wire:submit="save" class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        <fieldset class="fieldset md:col-span-2 xl:col-span-3"><legend class="fieldset-legend">Lote disponible</legend><select wire:model="lote_id" class="select select-bordered w-full"><option value="">Selecciona un lote</option>@foreach($lotesDisponibles as $lote)<option value="{{ $lote->id }}">Lote #{{ $lote->id }} · {{ $lote->producto?->nombre }} · cupos {{ $lote->cantidad_inicial - $lote->celulares_count }}/{{ $lote->cantidad_inicial }}</option>@endforeach</select>@error('lote_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">IMEI 1</legend><input wire:model="imei_1" class="input input-bordered w-full" />@error('imei_1')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">IMEI 2</legend><input wire:model="imei_2" class="input input-bordered w-full" />@error('imei_2')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Serial</legend><input wire:model="numero_serial" class="input input-bordered w-full" />@error('numero_serial')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Capacidad</legend><input wire:model="capacidad" class="input input-bordered w-full" placeholder="128 GB" />@error('capacidad')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Color</legend><input wire:model="color" class="input input-bordered w-full" />@error('color')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Estado</legend><select wire:model="estado_equipo_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($estadosEquipo as $estado)<option value="{{ $estado->id }}">{{ ucfirst($estado->nombre) }}</option>@endforeach</select>@error('estado_equipo_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Foto caja</legend><input wire:model="foto_caja" class="input input-bordered w-full" placeholder="Ruta o referencia" />@error('foto_caja')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset md:col-span-2 xl:col-span-3"><legend class="fieldset-legend">Observacion</legend><textarea wire:model="observacion" class="textarea textarea-bordered min-h-24 w-full"></textarea>@error('observacion')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <div class="md:col-span-2 xl:col-span-3 flex justify-end"><button type="submit" class="btn btn-primary rounded-2xl shadow-lg shadow-primary/20">{{ $editing ? 'Guardar unidad' : 'Registrar unidad' }}</button></div>
                    </form>
                </div>
            @endif

            <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80">
                <table class="table">
                    <thead><tr><th>Producto</th><th>IMEI / serial</th><th>Lote</th><th>Estado</th><th></th></tr></thead>
                    <tbody>
                        @forelse($unidades as $unidad)
                            <tr>
                                <td><div class="font-bold">{{ $unidad->producto?->nombre }}</div><div class="text-sm opacity-50">{{ $unidad->producto?->codigo_interno }}</div></td>
                                <td><div>{{ $unidad->imei_1 }}</div><div class="text-sm opacity-50">{{ $unidad->numero_serial ?: 'Sin serial' }}</div></td>
                                <td><div>Lote #{{ $unidad->lote_id }}</div><div class="text-sm opacity-50">Compra {{ $unidad->lote?->compraDetalle?->compra?->nro_documento ?: '#'.$unidad->lote?->compraDetalle?->compra_id }}</div></td>
                                <td><span class="badge badge-soft">{{ ucfirst($unidad->estadoEquipo?->nombre ?? 'sin estado') }}</span></td>
                                <td class="text-right"><div class="join join-horizontal">@can('celulares.registrar')<button wire:click="edit({{ $unidad->id }})" class="btn btn-ghost btn-xs join-item">editar</button><button wire:click="confirmDelete({{ $unidad->id }})" class="btn btn-ghost btn-xs join-item text-error">eliminar</button>@endcan</div></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-8 text-center text-base-content/55">Todavia no hay unidades IMEI registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($unidades->hasPages())
                <div class="flex justify-center">{{ $unidades->links() }}</div>
            @endif
        </div>
    </section>

    @if ($pendingDelete)
        <dialog class="modal modal-open"><div class="modal-box rounded-[1.75rem]"><h3 class="text-xl font-black">Eliminar unidad</h3><p class="mt-3 text-base-content/65">Vas a eliminar la unidad <span class="font-semibold">{{ $pendingDelete->imei_1 }}</span>.</p><div class="modal-action"><button wire:click="cancelDelete" class="btn btn-ghost">Cancelar</button><button wire:click="delete" class="btn btn-error">Eliminar</button></div></div></dialog>
    @endif
</div>
