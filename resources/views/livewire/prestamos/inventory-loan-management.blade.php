<div class="space-y-6">
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100/85 p-5 shadow-sm"><p class="text-sm text-base-content/55">Prestamos</p><p class="mt-2 text-3xl font-black">{{ $stats['total'] }}</p><p class="mt-2 text-sm text-base-content/55">Control operativo de salidas y seguimiento</p></div>
        <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100/85 p-5 shadow-sm"><p class="text-sm text-base-content/55">Entregados</p><p class="mt-2 text-3xl font-black">{{ $stats['entregados'] }}</p><p class="mt-2 text-sm text-base-content/55">Con impacto real sobre stock por FIFO</p></div>
        <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100/85 p-5 shadow-sm"><p class="text-sm text-base-content/55">Pendientes</p><p class="mt-2 text-3xl font-black">{{ $stats['pendientes'] }}</p><p class="mt-2 text-sm text-base-content/55">Prestamos aun abiertos</p></div>
        <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100/85 p-5 shadow-sm"><p class="text-sm text-base-content/55">Cerrados</p><p class="mt-2 text-3xl font-black">{{ $stats['cerrados'] }}</p><p class="mt-2 text-sm text-base-content/55">Seguimiento completado</p></div>
    </div>

    <div class="rounded-[1.75rem] border border-base-300/70 bg-base-100/80 p-4 shadow-sm sm:p-5">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-xl font-black sm:text-2xl">Prestamos de inventario</h2>
                <p class="mt-2 text-sm text-base-content/65 sm:text-base">CRUD operativo para prestar inventario a clientes, proveedores o terceros. Los prestamos <span class="font-semibold">entregados</span> descuentan stock usando FIFO.</p>
            </div>
            @can('inventario.ajustar')
                <button wire:click="openCreate" class="btn btn-primary rounded-2xl">Nuevo prestamo</button>
            @endcan
        </div>

        <div class="mt-5 grid gap-4 xl:grid-cols-[minmax(0,1fr)_360px]">
            <div class="space-y-4">
                <label class="input input-bordered flex items-center gap-2 rounded-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" /><circle cx="11" cy="11" r="6" /></svg>
                    <input wire:model.live.debounce.250ms="search" type="text" class="grow" placeholder="Buscar tercero, producto o nota" />
                </label>

                <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80">
                    <table class="table">
                        <thead><tr><th>Prestamo</th><th>Tercero</th><th>Detalle</th><th>Estado</th><th></th></tr></thead>
                        <tbody>
                            @forelse($prestamos as $prestamo)
                                <tr>
                                    <td><div class="font-bold">{{ ucfirst($prestamo->tipoPrestamo?->nombre ?? 'sin tipo') }}</div><div class="text-sm opacity-50">{{ $prestamo->fecha_prestamo?->format('d/m/Y H:i') }}</div></td>
                                    <td><div>{{ $prestamo->proveedor?->nombre ?? $prestamo->cliente?->nombre_completo ?? $prestamo->nombre_tercero ?? 'Sin tercero' }}</div><div class="text-sm opacity-50">{{ ucfirst($prestamo->tipoTercero?->nombre ?? 'sin tipo') }}</div></td>
                                    <td><div class="font-medium">{{ $prestamo->detalles->count() }} item(s)</div><div class="text-sm opacity-50">{{ $prestamo->detalles->pluck('producto.nombre')->take(2)->implode(', ') }}{{ $prestamo->detalles->count() > 2 ? '...' : '' }}</div></td>
                                    <td><span class="badge badge-soft">{{ ucfirst($prestamo->estadoPrestamo?->nombre ?? 'sin estado') }}</span>@if($prestamo->fecha_limite)<div class="mt-2 text-xs opacity-50">Limite {{ $prestamo->fecha_limite->format('d/m/Y H:i') }}</div>@endif</td>
                                    <td class="text-right"><div class="join join-horizontal">@can('inventario.ajustar')<button wire:click="edit({{ $prestamo->id }})" class="btn btn-ghost btn-xs join-item">editar</button><button wire:click="confirmDelete({{ $prestamo->id }})" class="btn btn-ghost btn-xs join-item text-error">eliminar</button>@endcan</div></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-8 text-center text-base-content/55">Todavia no hay prestamos registrados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($prestamos->hasPages())
                    <div>{{ $prestamos->links() }}</div>
                @endif
            </div>

            <div>
                @if ($showForm)
                    <form wire:submit="save" class="rounded-[1.5rem] border border-base-300/70 bg-base-100/90 p-5 shadow-sm space-y-4">
                        <div>
                            <h3 class="text-lg font-black">{{ $editing ? 'Editar prestamo' : 'Nuevo prestamo' }}</h3>
                            @if(collect($tiposPrestamo)->firstWhere('id', $tipo_prestamo_id)?->nombre === 'recibido')
                                <p class="mt-1 text-sm text-warning">Los prestamos recibidos se registran para control, pero no generan lotes nuevos con el esquema actual.</p>
                            @endif
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <fieldset class="fieldset"><legend class="fieldset-legend">Tipo prestamo</legend><select wire:model.live="tipo_prestamo_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($tiposPrestamo as $tipo)<option value="{{ $tipo->id }}">{{ ucfirst($tipo->nombre) }}</option>@endforeach</select>@error('tipo_prestamo_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset"><legend class="fieldset-legend">Tipo tercero</legend><select wire:model="tipo_tercero_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($tiposTercero as $tipo)<option value="{{ $tipo->id }}">{{ ucfirst($tipo->nombre) }}</option>@endforeach</select>@error('tipo_tercero_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset"><legend class="fieldset-legend">Proveedor</legend><select wire:model="proveedor_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($proveedores as $proveedor)<option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>@endforeach</select>@error('proveedor_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset"><legend class="fieldset-legend">Cliente</legend><select wire:model="cliente_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($clientes as $cliente)<option value="{{ $cliente->id }}">{{ $cliente->nombre_completo }}</option>@endforeach</select>@error('cliente_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset sm:col-span-2"><legend class="fieldset-legend">Nombre tercero</legend><input wire:model="nombre_tercero" type="text" class="input input-bordered w-full" />@error('nombre_tercero')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset"><legend class="fieldset-legend">Fecha prestamo</legend><input wire:model="fecha_prestamo" type="datetime-local" class="input input-bordered w-full" />@error('fecha_prestamo')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset"><legend class="fieldset-legend">Fecha limite</legend><input wire:model="fecha_limite" type="datetime-local" class="input input-bordered w-full" />@error('fecha_limite')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset sm:col-span-2"><legend class="fieldset-legend">Estado</legend><select wire:model="estado_prestamo_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($estadosPrestamo as $estado)<option value="{{ $estado->id }}">{{ ucfirst($estado->nombre) }}</option>@endforeach</select>@error('estado_prestamo_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        </div>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Observacion</legend><textarea wire:model="observacion" class="textarea textarea-bordered min-h-24"></textarea>@error('observacion')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>

                        <div class="space-y-3 rounded-[1.25rem] border border-base-300/70 bg-base-200/45 p-4">
                            <div class="flex items-center justify-between"><h4 class="font-black">Detalle</h4><button type="button" wire:click="addDetail" class="btn btn-ghost btn-sm">Agregar linea</button></div>
                            @foreach($detalles as $index => $detalle)
                                <div class="grid gap-3 rounded-2xl border border-base-300/70 bg-base-100/80 p-3">
                                    <fieldset class="fieldset"><legend class="fieldset-legend">Producto</legend><select wire:model="detalles.{{ $index }}.producto_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($productos as $producto)<option value="{{ $producto->id }}">{{ $producto->nombre }}</option>@endforeach</select></fieldset>
                                    <div class="grid gap-3 sm:grid-cols-3">
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Cantidad</legend><input wire:model="detalles.{{ $index }}.cantidad" type="number" min="1" class="input input-bordered w-full" /></fieldset>
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Costo ref. Bs</legend><input wire:model="detalles.{{ $index }}.costo_referencia_bs" type="number" step="0.01" min="0" class="input input-bordered w-full" /></fieldset>
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Reposicion</legend><select wire:model="detalles.{{ $index }}.estado_reposicion_id" class="select select-bordered w-full">@foreach($estadosReposicion as $estado)<option value="{{ $estado->id }}">{{ ucfirst($estado->nombre) }}</option>@endforeach</select></fieldset>
                                    </div>
                                    <div class="text-right"><button type="button" wire:click="removeDetail({{ $index }})" class="btn btn-ghost btn-xs text-error">Quitar</button></div>
                                </div>
                            @endforeach
                            @error('detalles')<p class="text-sm text-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="flex justify-end gap-3"><button type="button" wire:click="cancelForm" class="btn btn-ghost">Cancelar</button><button type="submit" class="btn btn-primary">{{ $editing ? 'Guardar cambios' : 'Registrar prestamo' }}</button></div>
                    </form>
                @else
                    <div class="rounded-[1.5rem] border border-dashed border-base-300 bg-base-100/60 p-5 text-sm text-base-content/60">
                        Crea un prestamo cuando necesites sacar mercaderia sin venderla. Si el tipo es <span class="font-semibold">entregado</span>, el sistema descuenta stock por FIFO.
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if ($pendingDelete)
        <dialog class="modal modal-open"><div class="modal-box rounded-[1.75rem]"><h3 class="text-xl font-black">Eliminar prestamo</h3><p class="mt-3 text-base-content/65">Vas a eliminar el prestamo <span class="font-semibold">{{ ucfirst($pendingDelete->tipoPrestamo?->nombre ?? 'sin tipo') }}</span> para <span class="font-semibold">{{ $pendingDelete->proveedor?->nombre ?? $pendingDelete->cliente?->nombre_completo ?? $pendingDelete->nombre_tercero }}</span>.</p><div class="modal-action"><button wire:click="cancelDelete" class="btn btn-ghost">Cancelar</button><button wire:click="delete" class="btn btn-error">Eliminar</button></div></div></dialog>
    @endif
</div>
