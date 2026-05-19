<div class="space-y-6">
    <section class="card border border-base-300/70 bg-base-100 shadow-md">
        <div class="card-body gap-5 sm:gap-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">Catalogo de productos</h2>
                    <p class="mt-2 text-sm text-base-content/65 sm:text-base">Productos con categoria, marca, flags de serial/IMEI e integracion de imagenes.</p>
                </div>
                @can('productos.crear')
                    <a href="{{ route('productos.create') }}" wire:navigate class="btn btn-primary w-full rounded-2xl sm:w-auto">Nuevo producto</a>
                @endcan
            </div>

            <div class="grid gap-3 sm:gap-4 xl:grid-cols-[minmax(0,1fr)_24rem]">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Productos</div><div class="stat-value text-3xl">{{ $stats['total'] }}</div><div class="stat-desc">registros activos</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">IMEI</div><div class="stat-value text-3xl">{{ $stats['imei'] }}</div><div class="stat-desc">requieren trazabilidad</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Activos</div><div class="stat-value text-3xl text-success">{{ $stats['activos'] }}</div><div class="stat-desc">visibles en operacion</div></div></div>
                </div>
                <label class="input input-bordered flex items-center gap-3 rounded-2xl border-base-300 bg-base-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" /><circle cx="11" cy="11" r="6" /></svg>
                    <input wire:model.live.debounce.250ms="search" type="text" placeholder="Buscar por codigo, nombre o color" />
                </label>
            </div>

            <div class="space-y-3 lg:hidden">
                @forelse ($productos as $producto)
                    @php($cover = $producto->imagenPrincipal ? app(\App\Services\MediaStorageService::class)->productImageUrl($producto->imagenPrincipal) : null)
                    <div class="card border border-base-300/70 bg-base-100 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:shadow-lg">
                        <div class="relative w-full overflow-hidden rounded-t-[1.25rem] bg-base-200">
                            @if ($cover)
                                <img src="{{ $cover }}" alt="{{ $producto->nombre }}" class="h-48 w-full object-cover" />
                            @else
                                <div class="flex h-48 w-full flex-col items-center justify-center gap-3 bg-gradient-to-br from-base-200 via-base-100 to-primary/10 px-6 text-center">
                                    <div class="flex size-20 items-center justify-center rounded-3xl border border-base-300/70 bg-base-100/80 text-3xl font-black text-base-content/30 shadow-sm">
                                        {{ strtoupper(substr($producto->nombre, 0, 2)) }}
                                    </div>
                                    <span class="badge badge-ghost bg-base-100/80 text-base-content/55">Sin imagen</span>
                                </div>
                            @endif
                            <div class="absolute inset-x-0 top-0 flex items-center justify-between p-4">
                                <span class="badge badge-neutral badge-soft max-w-[9rem] truncate">{{ $producto->codigo_interno }}</span>
                                <span class="badge {{ $producto->activo ? 'badge-success badge-soft' : 'badge-ghost bg-base-100/80' }}">{{ $producto->activo ? 'Activo' : 'Inactivo' }}</span>
                            </div>
                        </div>

                        <div class="card-body gap-4 p-4">
                            <div class="min-w-0">
                                <p class="truncate text-xl font-black">{{ $producto->nombre }}</p>
                            </div>
                            <div class="grid gap-2 text-sm">
                                <p><span class="font-medium">Categoria:</span> {{ $producto->categoria?->nombre }}</p>
                                <p><span class="font-medium">Marca:</span> {{ $producto->marca?->nombre ?: 'Sin marca' }}</p>
                                <p><span class="font-medium">Color:</span> {{ $producto->color ?: 'Sin color' }}</p>
                                <div class="flex flex-wrap gap-2">
                                    @if ($producto->requiere_imei)<span class="badge badge-secondary badge-soft">IMEI</span>@endif
                                    @if ($producto->requiere_serial)<span class="badge badge-accent badge-soft">Serial</span>@endif
                                    @if (! $producto->requiere_imei && ! $producto->requiere_serial)<span class="badge badge-ghost">General</span>@endif
                                </div>
                            </div>
                            <div class="flex items-center justify-between gap-3 rounded-[1.25rem] border border-base-300/60 bg-base-200/40 px-3 py-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium">{{ $producto->color ?: 'Sin color' }}</p>
                                    @if($producto->codigo_barras)
                                        <p class="truncate text-xs text-base-content/45">{{ $producto->codigo_barras }}</p>
                                    @endif
                                </div>
                                <div class="join join-horizontal">
                                    @can('productos.editar')
                                        <a href="{{ route('productos.edit', $producto) }}" wire:navigate class="btn btn-ghost btn-sm join-item">editar</a>
                                    @endcan
                                    @can('productos.eliminar')
                                        <button wire:click="confirmDelete({{ $producto->id }})" class="btn btn-ghost btn-sm join-item text-error">eliminar</button>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100 p-6 text-center text-sm text-base-content/55">Todavia no hay productos registrados.</div>
                @endforelse
            </div>

            <div class="hidden lg:block">
                @if ($productos->isEmpty())
                    <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100 p-8 text-center text-sm text-base-content/55">
                        Todavia no hay productos registrados.
                    </div>
                @else
                    <div class="grid gap-5 xl:grid-cols-2 2xl:grid-cols-3">
                        @foreach ($productos as $producto)
                            @php($cover = $producto->imagenPrincipal ? app(\App\Services\MediaStorageService::class)->productImageUrl($producto->imagenPrincipal) : null)
                            <div>
                                <article class="card h-full rounded-[1.75rem] border border-base-300/70 bg-base-100 shadow-md transition-all duration-200 hover:-translate-y-1 hover:shadow-xl">
                                    <div class="relative w-full overflow-hidden rounded-t-[1.75rem] bg-base-200">
                                        @if ($cover)
                                            <img src="{{ $cover }}" alt="{{ $producto->nombre }}" class="h-56 w-full object-cover" />
                                        @else
                                            <div class="flex h-56 w-full flex-col items-center justify-center gap-3 bg-gradient-to-br from-base-200 via-base-100 to-primary/10 px-6 text-center">
                                                <div class="flex size-24 items-center justify-center rounded-[1.75rem] border border-base-300/70 bg-base-100/80 text-4xl font-black text-base-content/30 shadow-sm">
                                                    {{ strtoupper(substr($producto->nombre, 0, 2)) }}
                                                </div>
                                                <span class="badge badge-ghost bg-base-100/80 text-base-content/55">Sin imagen</span>
                                            </div>
                                        @endif
                                        <div class="absolute inset-x-0 top-0 flex items-center justify-between p-4">
                                            <span class="badge badge-neutral badge-soft max-w-[9rem] truncate">{{ $producto->codigo_interno }}</span>
                                            <span class="badge {{ $producto->activo ? 'badge-success badge-soft' : 'badge-ghost bg-base-100/80' }}">
                                                {{ $producto->activo ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="card-body gap-4 p-5">
                                        <div>
                                            <h3 class="text-xl font-black leading-tight">{{ $producto->nombre }}</h3>
                                            <p class="mt-1 text-sm text-base-content/55">
                                                {{ $producto->categoria?->nombre }} · {{ $producto->marca?->nombre ?: 'Sin marca' }}
                                            </p>
                                        </div>

                                        <div class="flex flex-wrap gap-2">
                                            @if ($producto->requiere_imei)
                                                <span class="badge badge-secondary badge-soft">IMEI</span>
                                            @endif
                                            @if ($producto->requiere_serial)
                                                <span class="badge badge-accent badge-soft">Serial</span>
                                            @endif
                                            @if (! $producto->requiere_imei && ! $producto->requiere_serial)
                                                <span class="badge badge-ghost">General</span>
                                            @endif
                                            @if ($producto->codigo_barras)
                                                <span class="badge badge-outline">CB</span>
                                            @endif
                                        </div>
                                        <div class="mt-1 flex items-center justify-between gap-3 rounded-[1.25rem] border border-base-300/60 bg-base-200/40 px-4 py-3">
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-medium">{{ $producto->color ?: 'Sin color' }}</p>
                                                @if($producto->codigo_barras)
                                                    <p class="truncate text-xs text-base-content/45">{{ $producto->codigo_barras }}</p>
                                                @endif
                                            </div>
                                            <div class="join join-horizontal">
                                                @can('productos.editar')
                                                    <a href="{{ route('productos.edit', $producto) }}" wire:navigate class="btn btn-ghost btn-xs join-item">editar</a>
                                                @endcan
                                                @can('productos.eliminar')
                                                    <button wire:click="confirmDelete({{ $producto->id }})" class="btn btn-ghost btn-xs join-item text-error">eliminar</button>
                                                @endcan
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div wire:loading.delay.grid wire:target="loadMore" class="grid gap-5 lg:grid-cols-2 2xl:grid-cols-3">
                @foreach (range(1, 3) as $index)
                    <div class="flex flex-col gap-4 rounded-[1.75rem] border border-base-300/70 bg-base-100 p-5 shadow-sm">
                        <div class="skeleton h-40 w-full rounded-[1.25rem]"></div>
                        <div class="skeleton h-5 w-40"></div>
                        <div class="skeleton h-4 w-full"></div>
                        <div class="skeleton h-4 w-2/3"></div>
                    </div>
                @endforeach
            </div>

            @if ($productos->hasMorePages())
                <div class="flex justify-center pt-2" x-intersect="$wire.loadMore()">
                    <button type="button" wire:click="loadMore" wire:loading.attr="disabled" wire:target="loadMore" class="btn btn-ghost rounded-2xl">
                        <span wire:loading.remove wire:target="loadMore">Cargar mas productos</span>
                        <span wire:loading wire:target="loadMore" class="loading loading-spinner loading-sm"></span>
                    </button>
                </div>
            @else
                <div class="pt-2 text-center text-xs text-base-content/45">
                    {{ $productos->total() }} productos cargados
                </div>
            @endif
        </div>
    </section>

    @if ($pendingDelete)
        <dialog class="modal modal-open"><div class="modal-box rounded-[1.75rem]"><h3 class="text-xl font-black">Eliminar producto</h3><p class="mt-3 text-base-content/65">Vas a eliminar <span class="font-semibold">{{ $pendingDelete->nombre }}</span> y sus imagenes asociadas.</p><div class="modal-action"><button wire:click="cancelDelete" class="btn btn-ghost">Cancelar</button><button wire:click="delete" class="btn btn-error">Eliminar</button></div></div></dialog>
    @endif
</div>
