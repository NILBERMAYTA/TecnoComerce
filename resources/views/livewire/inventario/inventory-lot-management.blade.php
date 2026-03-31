<div class="space-y-6">
    <section class="card border border-base-300/70 bg-base-100/85 shadow-xl backdrop-blur">
        <div class="card-body gap-5 sm:gap-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">Lotes de inventario</h2>
                    <p class="mt-2 text-sm text-base-content/65 sm:text-base">Consulta y control de stock por lote. Los lotes nacen automaticamente desde el modulo de compras.</p>
                </div>
            </div>

            <div class="grid gap-3 sm:gap-4 xl:grid-cols-[minmax(0,1fr)_24rem]">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Lotes</div><div class="stat-value text-3xl">{{ $stats['total'] }}</div><div class="stat-desc">ingresos trazados</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Stock disponible</div><div class="stat-value text-3xl">{{ $stats['disponible'] }}</div><div class="stat-desc">unidades vigentes</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">IMEI pendientes</div><div class="stat-value text-3xl text-warning">{{ $stats['imei_pendiente'] }}</div><div class="stat-desc">lotes con equipos por registrar</div></div></div>
                </div>
                <label class="input input-bordered flex items-center gap-3 rounded-2xl border-base-300 bg-base-100/80">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" /><circle cx="11" cy="11" r="6" /></svg>
                    <input wire:model.live.debounce.250ms="search" type="text" placeholder="Buscar producto, proveedor o documento" />
                </label>
            </div>

            <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80">
                <table class="table">
                    <thead><tr><th>Lote</th><th>Producto</th><th>Proveedor</th><th>Stock</th><th>Costo</th><th></th></tr></thead>
                    <tbody>
                        @forelse($lotes as $lote)
                            <tr>
                                <td><div class="font-bold">Lote #{{ $lote->id }}</div><div class="text-sm opacity-50">{{ $lote->fecha_ingreso?->format('d/m/Y H:i') }}</div></td>
                                <td><div>{{ $lote->producto?->nombre }}</div><div class="text-sm opacity-50">{{ $lote->producto?->codigo_interno }}</div></td>
                                <td><div>{{ $lote->proveedor?->nombre }}</div><div class="text-sm opacity-50">Compra {{ $lote->compraDetalle?->compra?->nro_documento ?: '#'.$lote->compraDetalle?->compra_id }}</div></td>
                                <td><div class="font-medium">{{ $lote->cantidad_disponible }} / {{ $lote->cantidad_inicial }}</div><span class="badge badge-soft">{{ ucfirst($lote->estadoLote?->nombre ?? 'sin estado') }}</span></td>
                                <td>Bs {{ number_format((float) $lote->costo_unitario_bs, 2) }}</td>
                                <td class="text-right"><button wire:click="openLot({{ $lote->id }})" class="btn btn-ghost btn-xs">ver</button></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-8 text-center text-base-content/55">Todavia no hay lotes generados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($lotes->hasPages())
                <div class="flex justify-center">{{ $lotes->links() }}</div>
            @endif
        </div>
    </section>

    @if ($selectedLote)
        <dialog class="modal modal-open"><div class="modal-box max-w-3xl rounded-[1.75rem]"><div class="flex items-start justify-between gap-4"><div><h3 class="text-xl font-black">Detalle de lote #{{ $selectedLote->id }}</h3><p class="mt-2 text-sm text-base-content/60">{{ $selectedLote->producto?->nombre }} · {{ $selectedLote->proveedor?->nombre }}</p></div><button wire:click="closeLot" class="btn btn-ghost">Cerrar</button></div><div class="mt-5 grid gap-4 md:grid-cols-2"><div class="rounded-2xl bg-base-200/70 px-4 py-3"><p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Stock</p><p class="mt-2 text-xl font-black">{{ $selectedLote->cantidad_disponible }} / {{ $selectedLote->cantidad_inicial }}</p></div><div class="rounded-2xl bg-base-200/70 px-4 py-3"><p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Costo unitario Bs</p><p class="mt-2 text-xl font-black">{{ number_format((float) $selectedLote->costo_unitario_bs, 2) }}</p></div><div class="rounded-2xl bg-base-200/70 px-4 py-3"><p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Moneda origen</p><p class="mt-2 text-xl font-black">{{ $selectedLote->monedaOrigen?->codigo }}</p></div><div class="rounded-2xl bg-base-200/70 px-4 py-3"><p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Tipo cambio</p><p class="mt-2 text-xl font-black">{{ number_format((float) $selectedLote->tipo_cambio_aplicado, 4) }}</p></div></div>@if($selectedLote->celulares->isNotEmpty())<div class="mt-5"><h4 class="text-lg font-black">Unidades IMEI registradas</h4><div class="mt-3 overflow-x-auto rounded-2xl border border-base-300/70"><table class="table"><thead><tr><th>IMEI</th><th>Serial</th><th>Estado</th></tr></thead><tbody>@foreach($selectedLote->celulares as $unidad)<tr><td>{{ $unidad->imei_1 }}</td><td>{{ $unidad->numero_serial ?: 'Sin serial' }}</td><td>{{ ucfirst($unidad->estadoEquipo?->nombre ?? 'sin estado') }}</td></tr>@endforeach</tbody></table></div></div>@endif</div></dialog>
    @endif
</div>
