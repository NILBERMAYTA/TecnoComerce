@php
    $catalogs = [
        [
            'title' => 'Categorias',
            'description' => 'Base para clasificar productos antes de construir su CRUD.',
            'route' => 'configuracion.categorias-producto.index',
            'badge' => 'Productos',
        ],
        [
            'title' => 'Marcas',
            'description' => 'Fabricantes y lineas comerciales vinculadas a productos.',
            'route' => 'configuracion.marcas.index',
            'badge' => 'Productos',
        ],
        [
            'title' => 'Metodos de pago',
            'description' => 'Opciones para ventas, caja y cuentas por pagar.',
            'route' => 'configuracion.metodos-pago.index',
            'badge' => 'Ventas y pagos',
        ],
        [
            'title' => 'Tipos de proveedor',
            'description' => 'Normal, consignacion o mixto para desbloquear proveedores.',
            'route' => 'configuracion.tipos-proveedor.index',
            'badge' => 'Compras',
        ],
        [
            'title' => 'Monedas',
            'description' => 'Monedas base para compras, conversion y reportes.',
            'route' => 'configuracion.monedas.index',
            'badge' => 'Finanzas',
        ],
    ];
@endphp

<x-layouts.app title="Configuracion" heading="Configuracion" subheading="Catalogos y parametros base para desbloquear productos, compras y ventas." contentWidth="full">
    <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <section class="space-y-6">
            <div class="card border border-base-300/70 bg-base-100/85 shadow-xl backdrop-blur">
                <div class="card-body">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <div class="badge badge-primary badge-soft">Fase 1</div>
                            <h2 class="mt-3 text-3xl font-black tracking-tight">Catalogos base</h2>
                            <p class="mt-2 max-w-2xl text-base-content/65">
                                Estos cinco CRUDs son el siguiente paso correcto. Desbloquean productos, compras, pagos y la configuracion comercial del sistema.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($catalogs as $catalog)
                    <a href="{{ route($catalog['route']) }}" wire:navigate class="card border border-base-300/70 bg-base-100/85 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                        <div class="card-body">
                            <div class="badge badge-outline">{{ $catalog['badge'] }}</div>
                            <h3 class="mt-3 text-xl font-black">{{ $catalog['title'] }}</h3>
                            <p class="text-sm leading-6 text-base-content/65">{{ $catalog['description'] }}</p>
                            <div class="card-actions mt-2 justify-end">
                                <span class="btn btn-ghost btn-sm rounded-2xl">Abrir</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <aside class="space-y-6">
            <div class="card bg-neutral text-neutral-content shadow-xl">
                <div class="card-body">
                    <h3 class="card-title">Orden recomendado</h3>
                    <ul class="steps steps-vertical">
                        <li class="step step-primary">Categorias</li>
                        <li class="step step-primary">Marcas</li>
                        <li class="step step-primary">Metodos de pago</li>
                        <li class="step step-primary">Tipos de proveedor</li>
                        <li class="step step-primary">Monedas</li>
                    </ul>
                </div>
            </div>

            <div class="card border border-base-300/70 bg-base-100/85 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title">Que desbloquea</h3>
                    <ul class="list">
                        <li class="list-row">Productos con categoria y marca obligatorias</li>
                        <li class="list-row">Compras con moneda y tipo de proveedor</li>
                        <li class="list-row">Ventas y pagos con metodos configurables</li>
                    </ul>
                </div>
            </div>
        </aside>
    </div>
</x-layouts.app>
