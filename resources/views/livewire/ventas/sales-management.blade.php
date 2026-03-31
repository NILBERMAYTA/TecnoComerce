<div class="space-y-6">
    <section class="card border border-base-300/70 bg-base-100/85 shadow-xl backdrop-blur">
        <div class="card-body gap-5 sm:gap-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">Ventas</h2>
                    <p class="mt-2 text-sm text-base-content/65 sm:text-base">Modulo transaccional de ventas con FIFO, cliente, IMEI, pagos y calculo de ganancia.</p>
                </div>
                @can('ventas.crear')
                    <button wire:click="openCreate" class="btn btn-primary w-full rounded-2xl shadow-lg shadow-primary/20 sm:w-auto">Nueva venta</button>
                @endcan
            </div>

            <div class="grid gap-3 sm:gap-4 xl:grid-cols-[minmax(0,1fr)_24rem]">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Ventas</div><div class="stat-value text-3xl">{{ $stats['total'] }}</div><div class="stat-desc">operaciones registradas</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Monto Bs</div><div class="stat-value text-3xl">{{ number_format($stats['monto'], 2) }}</div><div class="stat-desc">facturado</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Ganancia</div><div class="stat-value text-3xl text-success">{{ number_format($stats['ganancia'], 2) }}</div><div class="stat-desc">margen bruto</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Caja</div><div class="stat-value text-xl">{{ $openRegister ? 'Abierta' : 'Cerrada' }}</div><div class="stat-desc">{{ $openRegister?->caja?->nombre ?: 'sin apertura' }}</div></div></div>
                </div>
                <label class="input input-bordered flex items-center gap-3 rounded-2xl border-base-300 bg-base-100/80">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" /><circle cx="11" cy="11" r="6" /></svg>
                    <input wire:model.live.debounce.250ms="search" type="text" placeholder="Buscar cliente o producto" />
                </label>
            </div>

            @if ($showForm)
                <div class="rounded-[1.5rem] border border-primary/15 bg-primary/5 p-4 shadow-sm sm:p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <h3 class="text-xl font-black">Nueva venta</h3>
                        <button wire:click="cancelForm" class="btn btn-ghost rounded-2xl">Cancelar</button>
                    </div>

                    <form wire:submit="save" class="mt-5 space-y-5">
                        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                            <fieldset class="fieldset"><legend class="fieldset-legend">Cliente</legend><select wire:model="cliente_id" class="select select-bordered w-full"><option value="">Consumidor final</option>@foreach($clientes as $cliente)<option value="{{ $cliente->id }}">{{ $cliente->nombre_completo }}</option>@endforeach</select>@error('cliente_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset"><legend class="fieldset-legend">Fecha venta</legend><input wire:model="fecha_venta" type="datetime-local" class="input input-bordered w-full" />@error('fecha_venta')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                            <fieldset class="fieldset md:col-span-2 xl:col-span-1"><legend class="fieldset-legend">Observacion</legend><input wire:model="observacion" class="input input-bordered w-full" placeholder="Opcional" />@error('observacion')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        </div>

                        <div class="rounded-[1.25rem] border border-base-300/70 bg-base-100/80 p-4 sm:p-5">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"><div><h4 class="text-lg font-black">Detalle de venta</h4><p class="text-sm text-base-content/60">FIFO para stock general y seleccion de unidad para productos con IMEI.</p></div><button type="button" wire:click="addDetail" class="btn btn-outline rounded-2xl">Agregar item</button></div>
                            <div class="mt-4 space-y-3">
                                @foreach ($detalles as $index => $detalle)
                                    <div class="grid gap-3 rounded-2xl border border-base-300/70 bg-base-100 px-3 py-3 xl:grid-cols-[minmax(0,1.3fr)_8rem_10rem_minmax(0,1.1fr)_auto] xl:items-end">
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Producto</legend><select wire:model="detalles.{{ $index }}.producto_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($productos as $producto)<option value="{{ $producto->id }}">{{ $producto->codigo_interno }} - {{ $producto->nombre }} (stock {{ (int) $producto->stock_disponible }})</option>@endforeach</select>@error('detalles.'.$index.'.producto_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Cantidad</legend><input wire:model="detalles.{{ $index }}.cantidad" type="number" min="1" class="input input-bordered w-full" />@error('detalles.'.$index.'.cantidad')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Precio Bs</legend><input wire:model="detalles.{{ $index }}.precio_unitario_bs" type="number" min="0.01" step="0.01" class="input input-bordered w-full" />@error('detalles.'.$index.'.precio_unitario_bs')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Unidad IMEI</legend><select wire:model="detalles.{{ $index }}.celular_unidad_id" class="select select-bordered w-full"><option value="">No aplica</option>@foreach($imeiDisponibles as $unidad)<option value="{{ $unidad->id }}">{{ $unidad->producto?->nombre }} · {{ $unidad->imei_1 }}</option>@endforeach</select>@error('detalles.'.$index.'.celular_unidad_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <button type="button" wire:click="removeDetail({{ $index }})" class="btn btn-ghost text-error">Quitar</button>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="rounded-[1.25rem] border border-base-300/70 bg-base-100/80 p-4 sm:p-5">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"><div><h4 class="text-lg font-black">Pagos</h4><p class="text-sm text-base-content/60">Los pagos se registran en caja abierta y deben cuadrar con el total.</p></div><button type="button" wire:click="addPayment" class="btn btn-outline rounded-2xl">Agregar pago</button></div>
                            <div class="mt-4 space-y-3">
                                @foreach ($pagos as $index => $pago)
                                    <div class="grid gap-3 rounded-2xl border border-base-300/70 bg-base-100 px-3 py-3 md:grid-cols-[minmax(0,1fr)_10rem_minmax(0,1fr)_auto] md:items-end">
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Metodo</legend><select wire:model="pagos.{{ $index }}.metodo_pago_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($metodosPago as $metodo)<option value="{{ $metodo->id }}">{{ ucfirst($metodo->nombre) }}</option>@endforeach</select>@error('pagos.'.$index.'.metodo_pago_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Monto Bs</legend><input wire:model="pagos.{{ $index }}.monto_bs" type="number" min="0.01" step="0.01" class="input input-bordered w-full" />@error('pagos.'.$index.'.monto_bs')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <fieldset class="fieldset"><legend class="fieldset-legend">Referencia</legend><input wire:model="pagos.{{ $index }}.referencia" class="input input-bordered w-full" placeholder="Opcional" />@error('pagos.'.$index.'.referencia')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                                        <button type="button" wire:click="removePayment({{ $index }})" class="btn btn-ghost text-error">Quitar</button>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid gap-3 md:grid-cols-3">
                            <div class="rounded-2xl bg-base-200/70 px-4 py-3"><p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Total venta</p><p class="mt-2 text-2xl font-black">{{ number_format($this->computedTotals['subtotal_bs'], 2) }}</p></div>
                            <div class="rounded-2xl bg-base-200/70 px-4 py-3"><p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Pagado</p><p class="mt-2 text-2xl font-black">{{ number_format($this->computedTotals['payments_bs'], 2) }}</p></div>
                            <div class="rounded-2xl bg-base-200/70 px-4 py-3"><p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Diferencia</p><p class="mt-2 text-2xl font-black {{ $this->computedTotals['difference_bs'] === 0.0 ? 'text-success' : 'text-warning' }}">{{ number_format($this->computedTotals['difference_bs'], 2) }}</p></div>
                        </div>

                        <div class="flex justify-end"><button type="submit" class="btn btn-primary rounded-2xl shadow-lg shadow-primary/20">Registrar venta</button></div>
                    </form>
                </div>
            @endif

            <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80">
                <table class="table">
                    <thead><tr><th>Venta</th><th>Cliente</th><th>Total / ganancia</th><th>Estado</th><th></th></tr></thead>
                    <tbody>
                        @forelse($ventas as $venta)
                            <tr>
                                <td><div class="font-bold">Venta #{{ $venta->id }}</div><div class="text-sm opacity-50">{{ $venta->fecha_venta?->format('d/m/Y H:i') }}</div></td>
                                <td><div>{{ $venta->cliente?->nombre_completo ?: 'Consumidor final' }}</div><div class="text-sm opacity-50">{{ $venta->detalles->count() }} item(s)</div></td>
                                <td><div class="font-medium">Bs {{ number_format((float) $venta->total_bs, 2) }}</div><div class="text-sm opacity-50">Ganancia Bs {{ number_format((float) $venta->ganancia_total_bs, 2) }}</div></td>
                                <td><span class="badge badge-soft">{{ ucfirst($venta->estadoVenta?->nombre ?? 'sin estado') }}</span></td>
                                <td class="text-right">@can('ventas.anular') @if($venta->estadoVenta?->nombre !== 'anulada')<button wire:click="confirmAnnul({{ $venta->id }})" class="btn btn-ghost btn-xs text-error">anular</button>@endif @endcan</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-8 text-center text-base-content/55">Todavia no hay ventas registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($ventas->hasPages())
                <div class="flex justify-center">{{ $ventas->links() }}</div>
            @endif
        </div>
    </section>

    @if ($pendingAnnul)
        <dialog class="modal modal-open"><div class="modal-box rounded-[1.75rem]"><h3 class="text-xl font-black">Anular venta</h3><p class="mt-3 text-base-content/65">Se revertira FIFO, IMEI y el estado de la venta #{{ $pendingAnnul->id }}.</p><div class="modal-action"><button wire:click="cancelAnnul" class="btn btn-ghost">Cancelar</button><button wire:click="annul" class="btn btn-error">Anular</button></div></div></dialog>
    @endif
</div>
