<div class="space-y-6">
    <section class="card border border-base-300/70 bg-base-100/85 shadow-xl backdrop-blur">
        <div class="card-body gap-5 sm:gap-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">Compras</h2>
                    <p class="mt-2 text-sm text-base-content/65 sm:text-base">Modulo transaccional de compras con detalle por producto y generacion automatica de lotes de inventario.</p>
                </div>
                @can('compras.crear')
                    <button wire:click="openCreate" class="btn btn-primary w-full rounded-2xl shadow-lg shadow-primary/20 sm:w-auto">Nueva compra</button>
                @endcan
            </div>

            <div class="grid gap-3 sm:gap-4 xl:grid-cols-[minmax(0,1fr)_24rem]">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Compras</div><div class="stat-value text-3xl">{{ $stats['total'] }}</div><div class="stat-desc">documentos registrados</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Total Bs</div><div class="stat-value text-3xl">{{ number_format($stats['total_bs'], 2) }}</div><div class="stat-desc">monto acumulado</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Pendientes</div><div class="stat-value text-3xl text-warning">{{ $stats['pendientes'] }}</div><div class="stat-desc">sin cerrar</div></div></div>
                </div>
                <label class="input input-bordered flex items-center gap-3 rounded-2xl border-base-300 bg-base-100/80">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" /><circle cx="11" cy="11" r="6" /></svg>
                    <input wire:model.live.debounce.250ms="search" type="text" placeholder="Buscar por proveedor, producto o documento" />
                </label>
            </div>

            @if ($showForm)
                <div class="rounded-[1.5rem] border border-primary/15 bg-primary/5 p-4 shadow-sm sm:p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <h3 class="text-xl font-black">{{ $editing ? 'Editar compra' : 'Nueva compra' }}</h3>
                        <button wire:click="cancelForm" class="btn btn-ghost rounded-2xl">Cancelar</button>
                    </div>

                    <form wire:submit="save" class="mt-5 space-y-5">
                        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                            <fieldset class="fieldset"><legend class="fieldset-legend">Proveedor</legend><select wire:model="proveedor_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($proveedores as $proveedor)<option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>@endforeach</select>@error('proveedor_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset"><legend class="fieldset-legend">Fecha compra</legend><input wire:model="fecha_compra" type="datetime-local" class="input input-bordered w-full" />@error('fecha_compra')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset"><legend class="fieldset-legend">Nro documento</legend><input wire:model="nro_documento" class="input input-bordered w-full" placeholder="Opcional" />@error('nro_documento')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset"><legend class="fieldset-legend">Estado</legend><select wire:model="estado_compra_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($estadosCompra as $estado)<option value="{{ $estado->id }}">{{ ucfirst($estado->nombre) }}</option>@endforeach</select>@error('estado_compra_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset"><legend class="fieldset-legend">Moneda</legend><select wire:model.live="moneda_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($monedas as $moneda)<option value="{{ $moneda->id }}">{{ $moneda->codigo }} - {{ $moneda->nombre }}</option>@endforeach</select>@error('moneda_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset"><legend class="fieldset-legend">Tipo cambio guardado</legend><select wire:model="tipo_cambio_id" class="select select-bordered w-full"><option value="">Manual / no aplica</option>@foreach($tiposCambio as $tipoCambio)<option value="{{ $tipoCambio->id }}">{{ $tipoCambio->fecha->format('d/m/Y') }} - {{ number_format($tipoCambio->valor, 4) }}</option>@endforeach</select>@error('tipo_cambio_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset"><legend class="fieldset-legend">Tipo cambio aplicado</legend><input wire:model="tipo_cambio_manual" type="number" step="0.0001" min="0.0001" class="input input-bordered w-full" @disabled(($monedas->firstWhere('id', $moneda_id)?->codigo ?? null) === 'BOB') />@error('tipo_cambio_manual')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset md:col-span-2 xl:col-span-1"><legend class="fieldset-legend">Observacion</legend><input wire:model="observacion" class="input input-bordered w-full" placeholder="Opcional" />@error('observacion')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        </div>

                        <div class="rounded-[1.25rem] border border-base-300/70 bg-base-100/80 p-4 sm:p-5">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h4 class="text-lg font-black">Detalle de compra</h4>
                                    <p class="text-sm text-base-content/60">Cada item genera un lote automaticamente al guardar.</p>
                                </div>
                                <button type="button" wire:click="addDetail" class="btn btn-outline rounded-2xl">Agregar item</button>
                            </div>

                            @error('detalles')<div role="alert" class="alert alert-error alert-soft mt-4 text-sm"><span>{{ $message }}</span></div>@enderror

                            <div class="mt-4 space-y-3">
                                @foreach ($detalles as $index => $detalle)
                                    <div class="grid gap-3 rounded-2xl border border-base-300/70 bg-base-100 px-3 py-3 md:grid-cols-[minmax(0,1.6fr)_9rem_11rem_auto] md:items-end">
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Producto</legend><select wire:model="detalles.{{ $index }}.producto_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($productos as $producto)<option value="{{ $producto->id }}">{{ $producto->codigo_interno }} - {{ $producto->nombre }}</option>@endforeach</select>@error('detalles.'.$index.'.producto_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Cantidad</legend><input wire:model="detalles.{{ $index }}.cantidad" type="number" min="1" class="input input-bordered w-full" />@error('detalles.'.$index.'.cantidad')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Costo unitario</legend><input wire:model="detalles.{{ $index }}.costo_unitario_original" type="number" min="0.01" step="0.01" class="input input-bordered w-full" />@error('detalles.'.$index.'.costo_unitario_original')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <button type="button" wire:click="removeDetail({{ $index }})" class="btn btn-ghost text-error">Quitar</button>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid gap-3 md:grid-cols-3">
                            <div class="rounded-2xl bg-base-200/70 px-4 py-3"><p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Items</p><p class="mt-2 text-2xl font-black">{{ $this->computedTotals['items'] }}</p></div>
                            <div class="rounded-2xl bg-base-200/70 px-4 py-3"><p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Subtotal origen</p><p class="mt-2 text-2xl font-black">{{ number_format($this->computedTotals['subtotal_original'], 2) }}</p></div>
                            <div class="rounded-2xl bg-base-200/70 px-4 py-3"><p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Total Bs</p><p class="mt-2 text-2xl font-black text-primary">{{ number_format($this->computedTotals['subtotal_bs'], 2) }}</p></div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="btn btn-primary rounded-2xl shadow-lg shadow-primary/20">{{ $editing ? 'Guardar compra' : 'Registrar compra' }}</button>
                        </div>
                    </form>
                </div>
            @endif

            <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80">
                <table class="table">
                    <thead><tr><th>Compra</th><th>Proveedor</th><th>Resumen</th><th>Estado</th><th></th></tr></thead>
                    <tbody>
                        @forelse($compras as $compra)
                            <tr>
                                <td><div class="font-bold">{{ $compra->nro_documento ?: 'Sin documento' }}</div><div class="text-sm opacity-50">{{ $compra->fecha_compra?->format('d/m/Y H:i') }}</div></td>
                                <td><div>{{ $compra->proveedor?->nombre }}</div><div class="text-sm opacity-50">{{ $compra->moneda?->codigo }}</div></td>
                                <td><div class="font-medium">Bs {{ number_format((float) $compra->total_bs, 2) }}</div><div class="text-sm opacity-50">{{ $compra->detalles->count() }} item(s)</div></td>
                                <td><span class="badge badge-soft">{{ ucfirst($compra->estadoCompra?->nombre ?? 'sin estado') }}</span></td>
                                <td class="text-right"><div class="join join-horizontal">@can('compras.editar')<button wire:click="edit({{ $compra->id }})" class="btn btn-ghost btn-xs join-item">editar</button>@endcan @can('compras.eliminar')<button wire:click="confirmDelete({{ $compra->id }})" class="btn btn-ghost btn-xs join-item text-error">eliminar</button>@endcan</div></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-8 text-center text-base-content/55">Todavia no hay compras registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($compras->hasPages())
                <div class="flex justify-center">
                    {{ $compras->links() }}
                </div>
            @endif
        </div>
    </section>

    @if ($pendingDelete)
        <dialog class="modal modal-open"><div class="modal-box rounded-[1.75rem]"><h3 class="text-xl font-black">Eliminar compra</h3><p class="mt-3 text-base-content/65">Vas a eliminar la compra de <span class="font-semibold">{{ $pendingDelete->proveedor?->nombre }}</span>.</p><div class="modal-action"><button wire:click="cancelDelete" class="btn btn-ghost">Cancelar</button><button wire:click="delete" class="btn btn-error">Eliminar</button></div></div></dialog>
    @endif
</div>
