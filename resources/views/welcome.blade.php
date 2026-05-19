<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="tecnova">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

        <title>TecnoComerce | Gestion comercial</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-base-100 text-base-content">
        <main class="min-h-screen">
            <section class="hero min-h-screen bg-base-100">
                <div class="hero-content min-h-screen w-full max-w-7xl flex-col px-4 py-6 sm:px-6 lg:px-8">
                    <div class="navbar rounded-box border border-base-300 bg-base-100 shadow-sm">
                        <div class="navbar-start gap-3">
                            <img src="{{ asset('logo.png') }}" alt="TecnoComerce" class="size-11 rounded-box border border-base-300 bg-base-100 object-contain p-1">
                            <div>
                                <p class="text-lg font-black leading-none">TecnoComerce</p>
                                <p class="hidden text-xs text-base-content/55 sm:block">Comercio e inventario</p>
                            </div>
                        </div>
                        <div class="navbar-center hidden lg:flex">
                            <ul class="menu menu-horizontal gap-1 text-sm font-medium">
                                <li><a href="#operacion">Operacion</a></li>
                                <li><a href="#modulos">Modulos</a></li>
                                <li><a href="#control">Control</a></li>
                            </ul>
                        </div>
                        <div class="navbar-end">
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" wire:navigate class="btn btn-primary btn-sm">Ingresar</a>
                            @endif
                        </div>
                    </div>

                    <div class="grid w-full flex-1 items-center gap-10 py-10 lg:grid-cols-[0.95fr_1.05fr] lg:py-8">
                        <div class="max-w-2xl">
                            <div class="badge badge-primary badge-outline badge-lg">Gestion comercial para tiendas</div>
                            <h1 class="mt-6 text-5xl font-black leading-[1.02] tracking-tight sm:text-6xl lg:text-7xl">
                                Ventas, stock y caja bajo control.
                            </h1>
                            <p class="mt-6 max-w-xl text-lg leading-8 text-base-content/68">
                                Administra productos, equipos celulares, compras, clientes y reportes desde un solo panel operativo.
                            </p>
                            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                                @if (Route::has('login'))
                                    <a href="{{ route('login') }}" wire:navigate class="btn btn-primary btn-lg">Empezar ahora</a>
                                @endif
                                <a href="#modulos" class="btn btn-outline btn-lg">Ver modulos</a>
                            </div>
                        </div>

                        <div class="mockup-window border border-base-300 bg-base-100 shadow-2xl">
                            <div class="border-t border-base-300 bg-base-200 p-4 sm:p-6">
                                <div class="grid gap-4">
                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                        <div>
                                            <p class="text-sm text-base-content/55">Resumen del dia</p>
                                            <h2 class="text-2xl font-black">Panel operativo</h2>
                                        </div>
                                        <span class="badge badge-success badge-soft">Caja abierta</span>
                                    </div>

                                    <div class="stats stats-vertical border border-base-300 bg-base-100 shadow-sm lg:stats-horizontal">
                                        <div class="stat">
                                            <div class="stat-title">Ventas</div>
                                            <div class="stat-value text-primary">Bs 8,420</div>
                                            <div class="stat-desc">12 operaciones</div>
                                        </div>
                                        <div class="stat">
                                            <div class="stat-title">Inventario bajo</div>
                                            <div class="stat-value text-warning">7</div>
                                            <div class="stat-desc">Requieren reposicion</div>
                                        </div>
                                        <div class="stat">
                                            <div class="stat-title">Cuentas</div>
                                            <div class="stat-value text-secondary">5</div>
                                            <div class="stat-desc">Pendientes de pago</div>
                                        </div>
                                    </div>

                                    <div class="overflow-x-auto rounded-box border border-base-300 bg-base-100">
                                        <table class="table table-zebra">
                                            <thead>
                                                <tr>
                                                    <th>Producto</th>
                                                    <th>Stock</th>
                                                    <th>Estado</th>
                                                    <th class="text-right">Valor</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>iPhone 13 128GB</td>
                                                    <td>4</td>
                                                    <td><span class="badge badge-success badge-soft">Disponible</span></td>
                                                    <td class="text-right">Bs 15,200</td>
                                                </tr>
                                                <tr>
                                                    <td>Galaxy A55 256GB</td>
                                                    <td>1</td>
                                                    <td><span class="badge badge-warning badge-soft">Minimo</span></td>
                                                    <td class="text-right">Bs 3,950</td>
                                                </tr>
                                                <tr>
                                                    <td>Cargador USB-C 20W</td>
                                                    <td>18</td>
                                                    <td><span class="badge badge-info badge-soft">Alta rotacion</span></td>
                                                    <td class="text-right">Bs 2,340</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="operacion" class="bg-base-200 py-14">
                <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
                    <div class="card card-border bg-base-100 shadow-sm">
                        <div class="card-body">
                            <div class="badge badge-primary badge-soft">Ventas</div>
                            <h2 class="card-title">Cobro rapido</h2>
                            <p class="text-base-content/65">Registra ventas, pagos mixtos y productos vendidos con seguimiento de caja.</p>
                        </div>
                    </div>
                    <div class="card card-border bg-base-100 shadow-sm">
                        <div class="card-body">
                            <div class="badge badge-secondary badge-soft">Inventario</div>
                            <h2 class="card-title">Stock trazable</h2>
                            <p class="text-base-content/65">Control por lotes, costos, moneda, seriales e IMEI para equipos celulares.</p>
                        </div>
                    </div>
                    <div class="card card-border bg-base-100 shadow-sm">
                        <div class="card-body">
                            <div class="badge badge-accent badge-soft">Finanzas</div>
                            <h2 class="card-title">Caja y cuentas</h2>
                            <p class="text-base-content/65">Aperturas, movimientos, proveedores, cuentas por pagar y comisiones.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="modulos" class="bg-base-100 py-14">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-[0.22em] text-primary">Modulos principales</p>
                            <h2 class="mt-2 text-3xl font-black tracking-tight">Todo lo necesario para operar la tienda.</h2>
                        </div>
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" wire:navigate class="btn btn-primary">Ingresar al panel</a>
                        @endif
                    </div>

                    <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                        @foreach ([
                            ['title' => 'Productos', 'copy' => 'Catalogo, imagenes, categorias y marcas.'],
                            ['title' => 'Clientes', 'copy' => 'Datos comerciales y seguimiento de ventas.'],
                            ['title' => 'Compras', 'copy' => 'Proveedores, lotes y reposicion de stock.'],
                            ['title' => 'Reportes', 'copy' => 'Lectura clara de ventas, inventario y caja.'],
                        ] as $module)
                            <article class="card card-border bg-base-100 shadow-sm">
                                <div class="card-body">
                                    <h3 class="card-title">{{ $module['title'] }}</h3>
                                    <p class="text-sm leading-6 text-base-content/62">{{ $module['copy'] }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="control" class="bg-neutral py-12 text-neutral-content">
                <div class="mx-auto flex max-w-7xl flex-col gap-5 px-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.22em] text-neutral-content/45">Acceso privado</p>
                        <h2 class="mt-2 text-3xl font-black">Ingresa con tu cuenta autorizada.</h2>
                    </div>
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" wire:navigate class="btn btn-primary btn-lg">Iniciar sesion</a>
                    @endif
                </div>
            </section>
        </main>
    </body>
</html>
