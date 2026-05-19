@php
    $money = fn ($value) => ((float) $value < 0 ? '-' : '') . 'Bs ' . number_format(abs((float) $value), 2);
    $number = fn ($value) => number_format((float) $value, 0);
    $metric = function ($value, string $format) use ($money, $number) {
        return match ($format) {
            'money' => $money($value),
            'percent' => number_format((float) $value, 1) . '%',
            default => $number($value),
        };
    };

    $accentClasses = [
        'primary' => ['panel' => 'border-primary/20 bg-primary/8', 'icon' => 'bg-primary text-primary-content', 'value' => 'text-primary'],
        'secondary' => ['panel' => 'border-secondary/20 bg-secondary/10', 'icon' => 'bg-secondary text-secondary-content', 'value' => 'text-secondary'],
        'accent' => ['panel' => 'border-accent/25 bg-accent/10', 'icon' => 'bg-accent text-accent-content', 'value' => 'text-accent'],
        'success' => ['panel' => 'border-success/25 bg-success/10', 'icon' => 'bg-success text-success-content', 'value' => 'text-success'],
        'warning' => ['panel' => 'border-warning/30 bg-warning/12', 'icon' => 'bg-warning text-warning-content', 'value' => 'text-warning'],
        'error' => ['panel' => 'border-error/25 bg-error/8', 'icon' => 'bg-error text-error-content', 'value' => 'text-error'],
        'neutral' => ['panel' => 'border-neutral/15 bg-neutral/5', 'icon' => 'bg-neutral text-neutral-content', 'value' => 'text-neutral'],
    ];

    $dailyMax = max(1, (float) collect($dailySales)->max('sales'));
    $monthlyMax = max(1, (float) collect($monthlySales)->max('sales'));
    $monthlyCount = max(1, count($monthlySales) - 1);
    $chartWidth = 640;
    $chartHeight = 220;
    $monthlyPoints = collect($monthlySales)->values()->map(function ($point, $index) use ($monthlyMax, $monthlyCount, $chartWidth, $chartHeight) {
        $x = $index * ($chartWidth / $monthlyCount);
        $y = $chartHeight - ((((float) $point['sales']) / $monthlyMax) * ($chartHeight - 28)) - 14;

        return round($x, 1) . ',' . round($y, 1);
    })->implode(' ');
    $monthlyAreaPoints = '0,' . $chartHeight . ' ' . $monthlyPoints . ' ' . $chartWidth . ',' . $chartHeight;
    $monthlyGridLines = collect(range(0, 4))->map(function ($line) use ($chartWidth, $chartHeight) {
        $y = 14 + (($chartHeight - 28) / 4) * $line;

        return '<line x1="0" x2="' . $chartWidth . '" y1="' . $y . '" y2="' . $y . '" class="text-base-content/10" stroke="currentColor" stroke-width="1" />';
    })->implode('');
    $monthlyDots = collect($monthlySales)->values()->map(function ($month, $index) use ($monthlyMax, $monthlyCount, $chartWidth, $chartHeight) {
        $x = $index * ($chartWidth / $monthlyCount);
        $y = $chartHeight - ((((float) $month['sales']) / $monthlyMax) * ($chartHeight - 28)) - 14;

        return '<circle cx="' . $x . '" cy="' . $y . '" r="6" class="text-base-100" fill="currentColor" />'
            . '<circle cx="' . $x . '" cy="' . $y . '" r="4" class="text-primary" fill="currentColor" />';
    })->implode('');
    $maxInventoryValue = max(1, (float) collect($topInventoryProducts)->max('valor_stock_bs'));
    $maxCategoryValue = max(1, (float) collect($categoryBreakdown)->max('valor_bs'));
    $maxProviderDebt = max(1, (float) collect($payables['by_provider'])->max('saldo_bs'));
@endphp

<x-layouts.app
    title="Dashboard"
    heading="Dashboard"
    subheading="Panel ejecutivo de productos, inventario y economia."
    contentWidth="full"
>
    <div class="space-y-5">
        <section class="overflow-hidden rounded-[1.75rem] border border-neutral/10 bg-neutral text-neutral-content shadow-xl">
            <div class="grid gap-0 xl:grid-cols-[minmax(0,1.4fr)_minmax(22rem,0.6fr)]">
                <div class="relative p-5 sm:p-6 lg:p-8">
                    <div class="absolute inset-0 opacity-20" style="background-image: linear-gradient(120deg, rgba(255,255,255,.18) 1px, transparent 1px), linear-gradient(30deg, rgba(255,255,255,.08) 1px, transparent 1px); background-size: 42px 42px;"></div>
                    <div class="relative">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="badge border-white/15 bg-white/10 text-neutral-content">Super Admin</span>
                            <span class="badge border-white/15 bg-white/10 text-neutral-content">Periodo {{ $period['label'] }}</span>
                        </div>

                        <div class="mt-7 max-w-4xl">
                            <p class="text-sm font-semibold uppercase tracking-[0.28em] text-neutral-content/50">TecnoComerce</p>
                            <h2 class="mt-2 max-w-3xl text-3xl font-black leading-tight tracking-tight sm:text-4xl xl:text-5xl">
                                Control comercial de productos, inventario y economia
                            </h2>
                            <p class="mt-4 max-w-2xl text-sm leading-6 text-neutral-content/68 sm:text-base">
                                Lectura consolidada de ventas confirmadas, margen, stock valorizado, compras, caja y compromisos con proveedores.
                            </p>
                        </div>

                        <div class="mt-8 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                            <div class="rounded-2xl border border-white/10 bg-white/8 p-4">
                                <p class="text-xs uppercase tracking-[0.22em] text-neutral-content/45">Productos activos</p>
                                <p class="mt-3 text-3xl font-black">{{ $number($meta['active_products']) }}</p>
                                <p class="mt-1 text-xs text-neutral-content/50">{{ $number($meta['products_without_image']) }} sin imagen</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/8 p-4">
                                <p class="text-xs uppercase tracking-[0.22em] text-neutral-content/45">Proveedores</p>
                                <p class="mt-3 text-3xl font-black">{{ $number($meta['active_suppliers']) }}</p>
                                <p class="mt-1 text-xs text-neutral-content/50">{{ $payables['due_soon_count'] }} cuentas vencen en 7 dias</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/8 p-4">
                                <p class="text-xs uppercase tracking-[0.22em] text-neutral-content/45">Caja abierta</p>
                                <p class="mt-3 text-3xl font-black">{{ $number($meta['open_registers']) }}</p>
                                <p class="mt-1 text-xs text-neutral-content/50">Flujo neto {{ $money($cashFlow['net']) }}</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/8 p-4">
                                <p class="text-xs uppercase tracking-[0.22em] text-neutral-content/45">Sin rotacion</p>
                                <p class="mt-3 text-3xl font-black">{{ $number($meta['slow_products']) }}</p>
                                <p class="mt-1 text-xs text-neutral-content/50">Sin venta en 60 dias</p>
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="border-t border-white/10 bg-white/[0.04] p-5 sm:p-6 xl:border-l xl:border-t-0">
                    <div class="flex h-full flex-col justify-between gap-6">
                        <div>
                            <p class="text-sm font-semibold text-neutral-content/70">Pulso mensual</p>
                            <div class="mt-4 space-y-3">
                                <div class="flex items-center justify-between gap-3 rounded-2xl border border-white/10 bg-white/8 px-4 py-3">
                                    <span class="text-sm text-neutral-content/60">Ingresos</span>
                                    <span class="font-black">{{ $money($cards[0]['value']) }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-3 rounded-2xl border border-white/10 bg-white/8 px-4 py-3">
                                    <span class="text-sm text-neutral-content/60">Ganancia</span>
                                    <span class="font-black">{{ $money($cards[1]['value']) }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-3 rounded-2xl border border-white/10 bg-white/8 px-4 py-3">
                                    <span class="text-sm text-neutral-content/60">Inventario</span>
                                    <span class="font-black">{{ $money($cards[2]['value']) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2">
                            @can('productos.ver')
                                <a href="{{ route('productos.index') }}" wire:navigate class="btn btn-sm border-white/10 bg-white/10 text-neutral-content hover:bg-white/15">Productos</a>
                            @endcan
                            @can('ventas.ver')
                                <a href="{{ route('ventas.index') }}" wire:navigate class="btn btn-sm border-white/10 bg-white/10 text-neutral-content hover:bg-white/15">Ventas</a>
                            @endcan
                            @can('reportes.ver')
                                <a href="{{ route('reportes.index') }}" wire:navigate class="btn btn-sm border-white/10 bg-white/10 text-neutral-content hover:bg-white/15">Reportes</a>
                            @endcan
                        </div>
                    </div>
                </aside>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($cards as $card)
                @php($classes = $accentClasses[$card['accent']] ?? $accentClasses['neutral'])
                <article class="rounded-[1.5rem] border bg-base-100 p-5 shadow-sm {{ $classes['panel'] }}">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-base-content/55">{{ $card['label'] }}</p>
                            <p class="mt-3 text-2xl font-black tracking-tight {{ $classes['value'] }}">
                                {{ $metric($card['value'], $card['format']) }}
                            </p>
                        </div>
                        <div class="flex size-11 shrink-0 items-center justify-center rounded-2xl shadow-sm {{ $classes['icon'] }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m7 15 3-3 2 2 5-6" />
                            </svg>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        <span class="text-sm text-base-content/60">{{ $card['detail'] }}</span>
                        @if ($card['trend'])
                            <span @class([
                                'badge badge-sm',
                                'badge-success badge-soft' => $card['trend']['tone'] === 'up',
                                'badge-error badge-soft' => $card['trend']['tone'] === 'down',
                                'badge-ghost' => $card['trend']['tone'] === 'neutral',
                            ])>
                                {{ $card['trend']['label'] }}
                            </span>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>

        <section class="grid gap-5 xl:grid-cols-[minmax(0,1.35fr)_minmax(22rem,0.65fr)]">
            <article class="rounded-[1.75rem] border border-base-300/70 bg-base-100 p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-base-content/40">Ventas</p>
                        <h3 class="mt-1 text-2xl font-black tracking-tight">Ingreso mensual</h3>
                    </div>
                    <span class="badge badge-primary badge-soft">6 meses</span>
                </div>

                <div class="mt-5 overflow-hidden rounded-2xl border border-base-300/70 bg-base-200/35 p-3">
                    <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" class="h-64 w-full" preserveAspectRatio="none" role="img" aria-label="Ingresos por mes">
                        <defs>
                            <linearGradient id="salesAreaGradient" x1="0" x2="0" y1="0" y2="1">
                                <stop offset="0%" stop-color="currentColor" stop-opacity=".24" />
                                <stop offset="100%" stop-color="currentColor" stop-opacity="0" />
                            </linearGradient>
                        </defs>
                        {!! $monthlyGridLines !!}
                        <polygon points="{{ $monthlyAreaPoints }}" class="text-primary" fill="url(#salesAreaGradient)" />
                        <polyline points="{{ $monthlyPoints }}" class="text-primary" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" />
                        {!! $monthlyDots !!}
                    </svg>
                </div>

                <div class="mt-4 grid gap-2 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach ($monthlySales as $month)
                        <div class="rounded-2xl border border-base-300/60 bg-base-100 px-3 py-3">
                            <p class="text-xs font-medium text-base-content/45">{{ $month['label'] }}</p>
                            <p class="mt-1 truncate text-sm font-black">{{ $money($month['sales']) }}</p>
                            <p class="mt-1 truncate text-xs text-success">{{ $money($month['profit']) }}</p>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="rounded-[1.75rem] border border-base-300/70 bg-base-100 p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-base-content/40">Ultimos 14 dias</p>
                        <h3 class="mt-1 text-2xl font-black tracking-tight">Ritmo diario</h3>
                    </div>
                    <span class="badge badge-secondary badge-soft">{{ $period['last30'] }}</span>
                </div>

                <div class="mt-6 flex h-64 items-end gap-2 rounded-2xl border border-base-300/70 bg-base-200/35 px-3 pb-3 pt-6">
                    @foreach ($dailySales as $day)
                        @php($height = $day['sales'] > 0 ? max(7, ($day['sales'] / $dailyMax) * 100) : 3)
                        <div class="flex h-full min-w-0 flex-1 flex-col justify-end gap-2">
                            <div class="tooltip tooltip-top flex h-full items-end" data-tip="{{ $day['label'] }} - {{ $money($day['sales']) }}">
                                <div class="mx-auto w-full max-w-8 rounded-t-xl bg-primary/75 transition-all duration-200 hover:bg-primary" style="height: {{ $height }}%;"></div>
                            </div>
                            <p class="truncate text-center text-[0.65rem] text-base-content/45">{{ substr($day['label'], 0, 2) }}</p>
                        </div>
                    @endforeach
                </div>
            </article>
        </section>

        <section class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
            <article class="rounded-[1.75rem] border border-base-300/70 bg-base-100 p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-base-content/40">Productos</p>
                        <h3 class="mt-1 text-2xl font-black tracking-tight">Mas vendidos por valor</h3>
                    </div>
                    @can('productos.ver')
                        <a href="{{ route('productos.index') }}" wire:navigate class="btn btn-primary btn-sm rounded-2xl">Catalogo</a>
                    @endcan
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Unid.</th>
                                <th>Venta</th>
                                <th>Margen</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($topProducts as $product)
                                @php($margin = (float) $product->total_bs > 0 ? (((float) $product->ganancia_bs / (float) $product->total_bs) * 100) : 0)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="flex size-10 items-center justify-center rounded-2xl bg-primary/10 text-sm font-black text-primary">
                                                {{ strtoupper(substr($product->nombre, 0, 2)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold">{{ $product->nombre }}</p>
                                                <p class="truncate text-xs text-base-content/45">{{ $product->codigo_interno }} - {{ $product->categoria }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $number($product->unidades) }}</td>
                                    <td>{{ $money($product->total_bs) }}</td>
                                    <td>
                                        <span @class([
                                            'badge badge-sm',
                                            'badge-success badge-soft' => $margin >= 20,
                                            'badge-warning badge-soft' => $margin < 20 && $margin > 0,
                                            'badge-ghost' => $margin <= 0,
                                        ])>{{ number_format($margin, 1) }}%</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-sm text-base-content/50">Sin ventas confirmadas en los ultimos 30 dias.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>

            <article class="rounded-[1.75rem] border border-base-300/70 bg-base-100 p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-base-content/40">Inventario</p>
                        <h3 class="mt-1 text-2xl font-black tracking-tight">Capital en stock</h3>
                    </div>
                    @can('inventario.ver')
                        <a href="{{ route('inventario.index') }}" wire:navigate class="btn btn-outline btn-sm rounded-2xl">Inventario</a>
                    @endcan
                </div>

                <div class="mt-5 space-y-3">
                    @forelse ($topInventoryProducts as $product)
                        @php($width = max(4, ((float) $product->valor_stock_bs / $maxInventoryValue) * 100))
                        <div class="rounded-2xl border border-base-300/70 bg-base-200/35 p-4">
                            <div class="flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="truncate font-semibold">{{ $product->nombre }}</p>
                                    <p class="mt-1 text-xs text-base-content/50">{{ $product->categoria ?: 'Sin categoria' }} - {{ $number($product->disponible) }} unidades</p>
                                </div>
                                <p class="shrink-0 text-sm font-black">{{ $money($product->valor_stock_bs) }}</p>
                            </div>
                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-base-300/70">
                                <div class="h-full rounded-full bg-secondary" style="width: {{ $width }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-base-300/70 bg-base-200/35 p-6 text-center text-sm text-base-content/50">
                            No hay lotes disponibles para valorar inventario.
                        </div>
                    @endforelse
                </div>
            </article>
        </section>

        <section class="grid gap-5 xl:grid-cols-[minmax(22rem,0.85fr)_minmax(0,1.15fr)]">
            <article class="rounded-[1.75rem] border border-base-300/70 bg-base-100 p-5 shadow-sm sm:p-6">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-base-content/40">Alertas</p>
                    <h3 class="mt-1 text-2xl font-black tracking-tight">Stock bajo minimo</h3>
                </div>

                <div class="mt-5 space-y-3">
                    @forelse ($lowStockProducts as $product)
                        @php($severity = (int) $product->disponible <= 0 ? 'badge-error' : 'badge-warning')
                        <div class="flex items-center justify-between gap-3 rounded-2xl border border-base-300/70 bg-base-200/35 px-4 py-3">
                            <div class="min-w-0">
                                <p class="truncate font-semibold">{{ $product->nombre }}</p>
                                <p class="truncate text-xs text-base-content/50">{{ $product->codigo_interno }} - minimo {{ $number($product->stock_minimo) }}</p>
                            </div>
                            <span class="badge {{ $severity }} badge-soft shrink-0">{{ $number($product->disponible) }} disp.</span>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-base-300/70 bg-base-200/35 p-6 text-center text-sm text-base-content/50">
                            No hay productos por debajo del stock minimo.
                        </div>
                    @endforelse
                </div>
            </article>

            <article class="rounded-[1.75rem] border border-base-300/70 bg-base-100 p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-base-content/40">Categorias</p>
                        <h3 class="mt-1 text-2xl font-black tracking-tight">Distribucion de valor</h3>
                    </div>
                    <span class="badge badge-accent badge-soft">{{ $number($meta['active_products']) }} productos</span>
                </div>

                <div class="mt-5 grid gap-3 lg:grid-cols-2">
                    @forelse ($categoryBreakdown as $category)
                        @php($width = max(4, ((float) $category->valor_bs / $maxCategoryValue) * 100))
                        <div class="rounded-2xl border border-base-300/70 bg-base-200/35 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate font-semibold">{{ $category->nombre }}</p>
                                    <p class="mt-1 text-xs text-base-content/50">{{ $number($category->productos) }} productos - {{ $number($category->unidades) }} unidades</p>
                                </div>
                                <p class="shrink-0 text-sm font-black">{{ $money($category->valor_bs) }}</p>
                            </div>
                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-base-300/70">
                                <div class="h-full rounded-full bg-accent" style="width: {{ $width }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-base-300/70 bg-base-200/35 p-6 text-center text-sm text-base-content/50 lg:col-span-2">
                            Sin categorias con stock disponible.
                        </div>
                    @endforelse
                </div>
            </article>
        </section>

        <section class="grid gap-5 xl:grid-cols-3">
            <article class="rounded-[1.75rem] border border-base-300/70 bg-base-100 p-5 shadow-sm sm:p-6">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-base-content/40">Proveedores</p>
                    <h3 class="mt-1 text-2xl font-black tracking-tight">Deuda concentrada</h3>
                </div>

                <div class="mt-5 space-y-3">
                    @forelse ($payables['by_provider'] as $provider)
                        @php($width = max(4, ((float) $provider->saldo_bs / $maxProviderDebt) * 100))
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <p class="truncate text-sm font-semibold">{{ $provider->nombre }}</p>
                                <p class="shrink-0 text-sm font-black">{{ $money($provider->saldo_bs) }}</p>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-base-300/70">
                                <div class="h-full rounded-full bg-warning" style="width: {{ $width }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-base-300/70 bg-base-200/35 p-6 text-center text-sm text-base-content/50">
                            No hay saldos pendientes.
                        </div>
                    @endforelse
                </div>
            </article>

            <article class="rounded-[1.75rem] border border-base-300/70 bg-base-100 p-5 shadow-sm sm:p-6">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-base-content/40">Caja</p>
                    <h3 class="mt-1 text-2xl font-black tracking-tight">Flujo operativo</h3>
                </div>

                <div class="mt-5 grid gap-3">
                    <div class="rounded-2xl border border-success/20 bg-success/10 p-4">
                        <p class="text-sm text-base-content/55">Ingresos</p>
                        <p class="mt-2 text-2xl font-black text-success">{{ $money($cashFlow['income']) }}</p>
                    </div>
                    <div class="rounded-2xl border border-error/20 bg-error/8 p-4">
                        <p class="text-sm text-base-content/55">Egresos</p>
                        <p class="mt-2 text-2xl font-black text-error">{{ $money($cashFlow['expense']) }}</p>
                    </div>
                    <div class="rounded-2xl border border-base-300/70 bg-base-200/35 p-4">
                        <p class="text-sm text-base-content/55">Neto</p>
                        <p @class([
                            'mt-2 text-2xl font-black',
                            'text-success' => $cashFlow['net'] >= 0,
                            'text-error' => $cashFlow['net'] < 0,
                        ])>{{ $money($cashFlow['net']) }}</p>
                    </div>
                </div>
            </article>

            <article class="rounded-[1.75rem] border border-base-300/70 bg-base-100 p-5 shadow-sm sm:p-6">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-base-content/40">Lotes</p>
                    <h3 class="mt-1 text-2xl font-black tracking-tight">Estado del stock</h3>
                </div>

                <div class="mt-5 space-y-3">
                    @forelse ($inventoryStatusBreakdown as $status)
                        <div class="flex items-center justify-between gap-3 rounded-2xl border border-base-300/70 bg-base-200/35 px-4 py-3">
                            <div>
                                <p class="font-semibold capitalize">{{ $status->nombre }}</p>
                                <p class="text-xs text-base-content/50">{{ $number($status->unidades) }} unidades</p>
                            </div>
                            <p class="text-sm font-black">{{ $money($status->valor_bs) }}</p>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-base-300/70 bg-base-200/35 p-6 text-center text-sm text-base-content/50">
                            No hay lotes registrados.
                        </div>
                    @endforelse
                </div>
            </article>
        </section>

        <section class="grid gap-5 xl:grid-cols-2">
            <article class="rounded-[1.75rem] border border-base-300/70 bg-base-100 p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-base-content/40">Ventas</p>
                        <h3 class="mt-1 text-2xl font-black tracking-tight">Movimientos recientes</h3>
                    </div>
                    @can('ventas.ver')
                        <a href="{{ route('ventas.index') }}" wire:navigate class="btn btn-outline btn-sm rounded-2xl">Ver ventas</a>
                    @endcan
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Venta</th>
                                <th>Cliente</th>
                                <th>Total</th>
                                <th>Ganancia</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentSales as $sale)
                                <tr>
                                    <td>
                                        <p class="font-semibold">#{{ $sale->id }}</p>
                                        <p class="text-xs text-base-content/45">{{ $sale->fecha_venta?->format('d/m H:i') }}</p>
                                    </td>
                                    <td>{{ $sale->cliente?->nombre_completo ?: 'Sin cliente' }}</td>
                                    <td>{{ $money($sale->total_bs) }}</td>
                                    <td class="text-success">{{ $money($sale->ganancia_total_bs) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-sm text-base-content/50">Sin ventas recientes.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>

            <article class="rounded-[1.75rem] border border-base-300/70 bg-base-100 p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-base-content/40">Compras</p>
                        <h3 class="mt-1 text-2xl font-black tracking-tight">Ingreso de mercaderia</h3>
                    </div>
                    @can('compras.ver')
                        <a href="{{ route('compras.index') }}" wire:navigate class="btn btn-outline btn-sm rounded-2xl">Ver compras</a>
                    @endcan
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Compra</th>
                                <th>Proveedor</th>
                                <th>Estado</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentPurchases as $purchase)
                                <tr>
                                    <td>
                                        <p class="font-semibold">#{{ $purchase->id }}</p>
                                        <p class="text-xs text-base-content/45">{{ $purchase->fecha_compra?->format('d/m H:i') }}</p>
                                    </td>
                                    <td>{{ $purchase->proveedor?->nombre }}</td>
                                    <td><span class="badge badge-ghost badge-sm capitalize">{{ $purchase->estadoCompra?->nombre }}</span></td>
                                    <td>{{ $money($purchase->total_bs) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-sm text-base-content/50">Sin compras recientes.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>
        </section>
    </div>
</x-layouts.app>
