<div class="space-y-6">
    <section class="card border border-base-300/70 bg-base-100/85 shadow-xl backdrop-blur">
        <div class="card-body gap-5 sm:gap-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">Inventario operativo</h2>
                    <p class="mt-2 text-sm text-base-content/65 sm:text-base">Control de lotes, trazabilidad de movimientos, ajustes y conteos fisicos contra sistema.</p>
                </div>
                <div class="flex flex-col gap-2 sm:flex-row">
                    @can('inventario.ajustar')<button wire:click="openAdjustmentForm" class="btn btn-primary rounded-2xl">Nuevo ajuste</button>@endcan
                    @can('inventario.contar')<button wire:click="openCountForm" class="btn btn-outline rounded-2xl">Nuevo conteo</button>@endcan
                </div>
            </div>

            <div class="grid gap-3 sm:gap-4 xl:grid-cols-[minmax(0,1fr)_24rem]">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Lotes</div><div class="stat-value text-3xl">{{ $stats['total_lotes'] }}</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Stock</div><div class="stat-value text-3xl">{{ $stats['stock_disponible'] }}</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Movimientos</div><div class="stat-value text-3xl">{{ $stats['movimientos'] }}</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Ajustes</div><div class="stat-value text-3xl">{{ $stats['ajustes'] }}</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Conteos</div><div class="stat-value text-3xl">{{ $stats['conteos'] }}</div></div></div>
                </div>
                <label class="input input-bordered flex items-center gap-3 rounded-2xl border-base-300 bg-base-100/80">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" /><circle cx="11" cy="11" r="6" /></svg>
                    <input wire:model.live.debounce.250ms="search" type="text" placeholder="Buscar producto, lote o referencia" />
                </label>
            </div>

            <div class="tabs tabs-box bg-base-200/70 p-1">
                <button type="button" wire:click="setSection('lotes')" class="tab {{ $section === 'lotes' ? 'tab-active' : '' }}">Lotes</button>
                <button type="button" wire:click="setSection('movimientos')" class="tab {{ $section === 'movimientos' ? 'tab-active' : '' }}">Movimientos</button>
                <button type="button" wire:click="setSection('ajustes')" class="tab {{ $section === 'ajustes' ? 'tab-active' : '' }}">Ajustes</button>
                <button type="button" wire:click="setSection('conteos')" class="tab {{ $section === 'conteos' ? 'tab-active' : '' }}">Conteos</button>
            </div>

            @if($showAdjustmentForm)
                <div class="rounded-[1.5rem] border border-primary/15 bg-primary/5 p-4 shadow-sm sm:p-5">
                    <div class="flex items-center justify-between gap-3"><h3 class="text-xl font-black">Registrar ajuste</h3><button wire:click="cancelForms" class="btn btn-ghost">Cancelar</button></div>
                    <form wire:submit="saveAdjustment" class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        <fieldset class="fieldset"><legend class="fieldset-legend">Producto</legend><select wire:model="producto_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($productos as $producto)<option value="{{ $producto->id }}">{{ $producto->codigo_interno }} - {{ $producto->nombre }}</option>@endforeach</select>@error('producto_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Lote</legend><select wire:model="lote_id" class="select select-bordered w-full"><option value="">Ajuste general</option>@foreach($lotesDisponibles as $lote)<option value="{{ $lote->id }}">Lote #{{ $lote->id }} · {{ $lote->producto?->nombre }}</option>@endforeach</select>@error('lote_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Tipo ajuste</legend><select wire:model="tipo_ajuste_inventario_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($tiposAjuste as $tipo)<option value="{{ $tipo->id }}">{{ ucfirst($tipo->nombre) }}</option>@endforeach</select>@error('tipo_ajuste_inventario_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Cantidad</legend><input wire:model="cantidad" type="number" min="1" class="input input-bordered w-full" />@error('cantidad')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Autorizado por</legend><input wire:model="autorizado_por" type="number" min="1" class="input input-bordered w-full" placeholder="ID usuario opcional" />@error('autorizado_por')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset md:col-span-2 xl:col-span-1"><legend class="fieldset-legend">Motivo</legend><input wire:model="motivo" class="input input-bordered w-full" />@error('motivo')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <div class="md:col-span-2 xl:col-span-3 flex justify-end"><button type="submit" class="btn btn-primary rounded-2xl">Guardar ajuste</button></div>
                    </form>
                </div>
            @endif

            @if($showCountForm)
                <div class="rounded-[1.5rem] border border-primary/15 bg-primary/5 p-4 shadow-sm sm:p-5">
                    <div class="flex items-center justify-between gap-3"><h3 class="text-xl font-black">Registrar conteo</h3><button wire:click="cancelForms" class="btn btn-ghost">Cancelar</button></div>
                    <form wire:submit="saveCount" class="mt-5 space-y-5">
                        <div class="grid gap-4 md:grid-cols-2">
                            <fieldset class="fieldset"><legend class="fieldset-legend">Nombre del conteo</legend><input wire:model="conteo_nombre" class="input input-bordered w-full" />@error('conteo_nombre')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset"><legend class="fieldset-legend">Observacion</legend><input wire:model="conteo_observacion" class="input input-bordered w-full" />@error('conteo_observacion')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        </div>
                        <div class="rounded-[1.25rem] border border-base-300/70 bg-base-100/80 p-4 sm:p-5">
                            <div class="flex items-center justify-between gap-3"><h4 class="text-lg font-black">Detalle del conteo</h4><button type="button" wire:click="addCountDetail" class="btn btn-outline rounded-2xl">Agregar linea</button></div>
                            <div class="mt-4 space-y-3">
                                @foreach ($conteo_detalles as $index => $detail)
                                    <div class="grid gap-3 rounded-2xl border border-base-300/70 bg-base-100 px-3 py-3 xl:grid-cols-[minmax(0,1.2fr)_minmax(0,1.1fr)_9rem_9rem_minmax(0,1fr)_auto] xl:items-end">
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Producto</legend><select wire:model="conteo_detalles.{{ $index }}.producto_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($productos as $producto)<option value="{{ $producto->id }}">{{ $producto->codigo_interno }} - {{ $producto->nombre }}</option>@endforeach</select>@error('conteo_detalles.'.$index.'.producto_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Lote</legend><select wire:model="conteo_detalles.{{ $index }}.lote_id" class="select select-bordered w-full"><option value="">Sin lote</option>@foreach($lotesDisponibles as $lote)<option value="{{ $lote->id }}">Lote #{{ $lote->id }} · {{ $lote->producto?->nombre }}</option>@endforeach</select>@error('conteo_detalles.'.$index.'.lote_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Sistema</legend><input wire:model="conteo_detalles.{{ $index }}.stock_sistema" type="number" min="0" class="input input-bordered w-full" />@error('conteo_detalles.'.$index.'.stock_sistema')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Fisico</legend><input wire:model="conteo_detalles.{{ $index }}.stock_fisico" type="number" min="0" class="input input-bordered w-full" />@error('conteo_detalles.'.$index.'.stock_fisico')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Observacion</legend><input wire:model="conteo_detalles.{{ $index }}.observacion" class="input input-bordered w-full" />@error('conteo_detalles.'.$index.'.observacion')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <button type="button" wire:click="removeCountDetail({{ $index }})" class="btn btn-ghost text-error">Quitar</button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="flex justify-end"><button type="submit" class="btn btn-primary rounded-2xl">Guardar conteo</button></div>
                    </form>
                </div>
            @endif

            @if($section === 'lotes')
                <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80"><table class="table"><thead><tr><th>Lote</th><th>Producto</th><th>Proveedor</th><th>Stock</th><th>Costo</th><th></th></tr></thead><tbody>@forelse($lotes as $lote)<tr><td><div class="font-bold">Lote #{{ $lote->id }}</div><div class="text-sm opacity-50">{{ $lote->fecha_ingreso?->format('d/m/Y H:i') }}</div></td><td><div>{{ $lote->producto?->nombre }}</div><div class="text-sm opacity-50">{{ $lote->producto?->codigo_interno }}</div></td><td><div>{{ $lote->proveedor?->nombre }}</div><div class="text-sm opacity-50">Compra {{ $lote->compraDetalle?->compra?->nro_documento ?: '#'.$lote->compraDetalle?->compra_id }}</div></td><td><div class="font-medium">{{ $lote->cantidad_disponible }} / {{ $lote->cantidad_inicial }}</div><span class="badge badge-soft">{{ ucfirst($lote->estadoLote?->nombre ?? 'sin estado') }}</span></td><td>Bs {{ number_format((float) $lote->costo_unitario_bs, 2) }}</td><td class="text-right"><button wire:click="openLot({{ $lote->id }})" class="btn btn-ghost btn-xs">ver</button></td></tr>@empty<tr><td colspan="6" class="py-8 text-center text-base-content/55">Todavia no hay lotes generados.</td></tr>@endforelse</tbody></table></div>
                @if ($lotes->hasPages())<div class="flex justify-center">{{ $lotes->links() }}</div>@endif
            @endif

            @if($section === 'movimientos')
                <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80"><table class="table"><thead><tr><th>Fecha</th><th>Producto</th><th>Lote</th><th>Tipo</th><th>Cantidad</th><th>Referencia</th></tr></thead><tbody>@forelse($movimientos as $movimiento)<tr><td>{{ $movimiento->fecha_movimiento?->format('d/m/Y H:i') }}</td><td><div>{{ $movimiento->producto?->nombre }}</div><div class="text-sm opacity-50">{{ $movimiento->producto?->codigo_interno }}</div></td><td>{{ $movimiento->lote_id ? '#'.$movimiento->lote_id : 'General' }}</td><td>{{ $movimiento->tipoMovimiento?->nombre }}</td><td>{{ $movimiento->cantidad }}</td><td>{{ class_basename((string) $movimiento->referencia_tipo) }} {{ $movimiento->referencia_id ? '#'.$movimiento->referencia_id : '' }}</td></tr>@empty<tr><td colspan="6" class="py-8 text-center text-base-content/55">Todavia no hay movimientos registrados.</td></tr>@endforelse</tbody></table></div>
                @if ($movimientos->hasPages())<div class="flex justify-center">{{ $movimientos->links() }}</div>@endif
            @endif

            @if($section === 'ajustes')
                <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80"><table class="table"><thead><tr><th>Fecha</th><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Motivo</th><th>Usuario</th></tr></thead><tbody>@forelse($ajustes as $ajuste)<tr><td>{{ $ajuste->fecha_ajuste?->format('d/m/Y H:i') }}</td><td><div>{{ $ajuste->producto?->nombre }}</div><div class="text-sm opacity-50">{{ $ajuste->lote_id ? 'Lote #'.$ajuste->lote_id : 'General' }}</div></td><td>{{ ucfirst($ajuste->tipoAjuste?->nombre ?? 'sin tipo') }}</td><td>{{ $ajuste->cantidad }}</td><td>{{ $ajuste->motivo }}</td><td>{{ $ajuste->registradoPor?->name }}</td></tr>@empty<tr><td colspan="6" class="py-8 text-center text-base-content/55">Todavia no hay ajustes registrados.</td></tr>@endforelse</tbody></table></div>
                @if ($ajustes->hasPages())<div class="flex justify-center">{{ $ajustes->links() }}</div>@endif
            @endif

            @if($section === 'conteos')
                <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80"><table class="table"><thead><tr><th>Conteo</th><th>Fecha</th><th>Estado</th><th>Diferencias</th><th></th></tr></thead><tbody>@forelse($conteos as $conteo)<tr><td><div class="font-bold">{{ $conteo->nombre }}</div><div class="text-sm opacity-50">{{ $conteo->detalles->count() }} linea(s)</div></td><td>{{ $conteo->fecha_conteo?->format('d/m/Y H:i') }}</td><td><span class="badge badge-soft">{{ ucfirst($conteo->estadoConteo?->nombre ?? 'sin estado') }}</span></td><td>{{ $conteo->detalles->sum('diferencia') }}</td><td class="text-right"><div class="join join-horizontal">@can('inventario.contar') @if(in_array($conteo->estadoConteo?->nombre, ['abierto', 'cerrado'], true))<button wire:click="closeCount({{ $conteo->id }})" class="btn btn-ghost btn-xs join-item">cerrar</button><button wire:click="applyCount({{ $conteo->id }})" class="btn btn-ghost btn-xs join-item text-primary">aplicar</button>@endif @endcan</div></td></tr>@empty<tr><td colspan="5" class="py-8 text-center text-base-content/55">Todavia no hay conteos registrados.</td></tr>@endforelse</tbody></table></div>
                @if ($conteos->hasPages())<div class="flex justify-center">{{ $conteos->links() }}</div>@endif
            @endif
        </div>
    </section>

    @if ($selectedLote)
        <dialog class="modal modal-open"><div class="modal-box max-w-3xl rounded-[1.75rem]"><div class="flex items-start justify-between gap-4"><div><h3 class="text-xl font-black">Detalle de lote #{{ $selectedLote->id }}</h3><p class="mt-2 text-sm text-base-content/60">{{ $selectedLote->producto?->nombre }} · {{ $selectedLote->proveedor?->nombre }}</p></div><button wire:click="closeLot" class="btn btn-ghost">Cerrar</button></div><div class="mt-5 grid gap-4 md:grid-cols-2"><div class="rounded-2xl bg-base-200/70 px-4 py-3"><p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Stock</p><p class="mt-2 text-xl font-black">{{ $selectedLote->cantidad_disponible }} / {{ $selectedLote->cantidad_inicial }}</p></div><div class="rounded-2xl bg-base-200/70 px-4 py-3"><p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Costo unitario Bs</p><p class="mt-2 text-xl font-black">{{ number_format((float) $selectedLote->costo_unitario_bs, 2) }}</p></div><div class="rounded-2xl bg-base-200/70 px-4 py-3"><p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Moneda origen</p><p class="mt-2 text-xl font-black">{{ $selectedLote->monedaOrigen?->codigo }}</p></div><div class="rounded-2xl bg-base-200/70 px-4 py-3"><p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Tipo cambio</p><p class="mt-2 text-xl font-black">{{ number_format((float) $selectedLote->tipo_cambio_aplicado, 4) }}</p></div></div>@if($selectedLote->movimientos->isNotEmpty())<div class="mt-5"><h4 class="text-lg font-black">Movimientos del lote</h4><div class="mt-3 overflow-x-auto rounded-2xl border border-base-300/70"><table class="table"><thead><tr><th>Fecha</th><th>Tipo</th><th>Cantidad</th></tr></thead><tbody>@foreach($selectedLote->movimientos as $movimiento)<tr><td>{{ $movimiento->fecha_movimiento?->format('d/m/Y H:i') }}</td><td>{{ $movimiento->tipoMovimiento?->nombre }}</td><td>{{ $movimiento->cantidad }}</td></tr>@endforeach</tbody></table></div></div>@endif</div></dialog>
    @endif
</div>
