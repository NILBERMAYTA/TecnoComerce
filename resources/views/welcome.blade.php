<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="tecnova">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

        <title>TecNova | Comercio, inventario y caja</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-base-200">
        <div class="hero min-h-screen bg-gradient-to-br from-base-200 via-base-100 to-base-300">
            <div class="hero-content w-full max-w-7xl flex-col gap-12 px-6 py-10 lg:px-10">
                <div class="navbar rounded-box border border-base-300/70 bg-base-100/85 shadow-sm backdrop-blur">
                    <div class="navbar-start gap-3">
                        <div class="avatar avatar-placeholder">
                            <div class="bg-primary text-primary-content w-12 rounded-2xl">
                                <span class="text-lg font-semibold">TN</span>
                            </div>
                        </div>
                        <div>
                            <p class="text-lg font-semibold tracking-tight">TecNova</p>
                            <p class="text-sm text-base-content/60">ERP comercial para tienda y celulares</p>
                        </div>
                    </div>
                    <div class="navbar-center hidden lg:flex">
                        <ul class="menu menu-horizontal gap-2 rounded-box bg-base-200 p-1 text-sm">
                            <li><a href="#modulos">Modulos</a></li>
                            <li><a href="#operacion">Operacion</a></li>
                            <li><a href="#control">Control</a></li>
                        </ul>
                    </div>
                    <div class="navbar-end gap-2">
                        <div class="dropdown dropdown-end">
                            <div tabindex="0" role="button" class="btn btn-ghost btn-sm">
                                Tema
                            </div>
                            <ul tabindex="0" class="dropdown-content menu rounded-box z-10 mt-3 w-44 border border-base-300 bg-base-100 p-2 shadow-xl">
                                <li>
                                    <label class="flex cursor-pointer items-center justify-between gap-3 px-2 py-1">
                                        <span>tecnova</span>
                                        <input type="radio" name="theme-dropdown" class="theme-controller radio radio-sm" value="tecnova" />
                                    </label>
                                </li>
                                <li>
                                    <label class="flex cursor-pointer items-center justify-between gap-3 px-2 py-1">
                                        <span>business</span>
                                        <input type="radio" name="theme-dropdown" class="theme-controller radio radio-sm" value="business" />
                                    </label>
                                </li>
                            </ul>
                        </div>
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" wire:navigate class="btn btn-primary btn-sm">Ingresar</a>
                        @endif
                    </div>
                </div>

                <div class="grid items-center gap-8 lg:grid-cols-[1.1fr_0.9fr]">
                    <div class="space-y-6">
                        <div class="badge badge-primary badge-outline badge-lg">daisyUI 5 integrado</div>
                        <div class="space-y-4">
                            <h1 class="max-w-4xl text-5xl font-black leading-none tracking-tight sm:text-6xl lg:text-7xl">
                                Gestiona ventas, inventario y caja desde una sola vista operativa.
                            </h1>
                            <p class="max-w-2xl text-lg leading-8 text-base-content/70">
                                TecNova queda listo para construir paneles, formularios y modulos comerciales con componentes consistentes de daisyUI sobre Tailwind 4.
                            </p>
                        </div>
                        <div class="flex flex-col gap-3 sm:flex-row">
                            <a href="#operacion" class="btn btn-primary btn-lg">Ver interfaz base</a>
                            <a href="#modulos" class="btn btn-outline btn-lg">Explorar modulos</a>
                        </div>
                        <div class="stats stats-vertical gap-3 shadow-sm lg:stats-horizontal">
                            <div class="stat">
                                <div class="stat-title">Frontend</div>
                                <div class="stat-value text-primary">Tailwind 4</div>
                                <div class="stat-desc">Sin `tailwind.config.js`</div>
                            </div>
                            <div class="stat">
                                <div class="stat-title">Componentes</div>
                                <div class="stat-value text-secondary">daisyUI 5</div>
                                <div class="stat-desc">Tema propio listo para crecer</div>
                            </div>
                            <div class="stat">
                                <div class="stat-title">Base Laravel</div>
                                <div class="stat-value text-accent">Vite</div>
                                <div class="stat-desc">Integrado al flujo actual</div>
                            </div>
                        </div>
                    </div>

                    <div class="mockup-window border border-base-300 bg-base-100 shadow-2xl">
                        <div class="border-t border-base-300 bg-base-200 px-4 py-6">
                            <div class="grid gap-4">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm text-base-content/60">Resumen de hoy</p>
                                        <h2 class="text-2xl font-bold">Operacion central</h2>
                                    </div>
                                    <div class="join">
                                        <button class="btn btn-sm join-item btn-primary">Venta</button>
                                        <button class="btn btn-sm join-item">Compra</button>
                                        <button class="btn btn-sm join-item">Caja</button>
                                    </div>
                                </div>

                                <div class="grid gap-4 md:grid-cols-3">
                                    <div class="card bg-primary text-primary-content shadow-md">
                                        <div class="card-body gap-1">
                                            <p class="text-sm/5 opacity-80">Ventas del dia</p>
                                            <p class="text-3xl font-black">Bs 8,420</p>
                                            <p class="text-sm opacity-80">12 transacciones confirmadas</p>
                                        </div>
                                    </div>
                                    <div class="card bg-base-100 shadow-md">
                                        <div class="card-body gap-1">
                                            <p class="text-sm/5 text-base-content/60">Caja abierta</p>
                                            <p class="text-3xl font-black text-secondary">1 activa</p>
                                            <p class="text-sm text-base-content/60">Sin diferencias registradas</p>
                                        </div>
                                    </div>
                                    <div class="card bg-base-100 shadow-md">
                                        <div class="card-body gap-1">
                                            <p class="text-sm/5 text-base-content/60">Alertas</p>
                                            <p class="text-3xl font-black text-warning">7</p>
                                            <p class="text-sm text-base-content/60">Stock minimo y lotes agotados</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="overflow-x-auto rounded-box border border-base-300 bg-base-100">
                                    <table class="table table-zebra">
                                        <thead>
                                            <tr>
                                                <th>Producto</th>
                                                <th>Stock</th>
                                                <th>Lote</th>
                                                <th>Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>iPhone 13 128GB</td>
                                                <td>4</td>
                                                <td>LT-204</td>
                                                <td><span class="badge badge-success badge-soft">Disponible</span></td>
                                            </tr>
                                            <tr>
                                                <td>Cargador USB-C 20W</td>
                                                <td>12</td>
                                                <td>LT-198</td>
                                                <td><span class="badge badge-info badge-soft">Rotacion alta</span></td>
                                            </tr>
                                            <tr>
                                                <td>Galaxy A55 256GB</td>
                                                <td>1</td>
                                                <td>LT-221</td>
                                                <td><span class="badge badge-warning badge-soft">Minimo</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <section id="modulos" class="grid gap-5 lg:grid-cols-3">
                    <div class="card card-border bg-base-100 shadow-sm">
                        <div class="card-body">
                            <div class="badge badge-secondary badge-soft">Inventario</div>
                            <h3 class="card-title text-2xl">Lotes, seriales e IMEI</h3>
                            <p class="text-base-content/70">
                                Preparado para productos normales y equipos celulares con seguimiento por unidad.
                            </p>
                            <ul class="list">
                                <li class="list-row px-0">
                                    <span class="status status-success mt-1"></span>
                                    <div class="list-col-grow">
                                        <div class="font-medium">Lotes con costo y moneda origen</div>
                                        <div class="text-sm text-base-content/60">Control por compra y disponibilidad</div>
                                    </div>
                                </li>
                                <li class="list-row px-0">
                                    <span class="status status-info mt-1"></span>
                                    <div class="list-col-grow">
                                        <div class="font-medium">Unidades celulares</div>
                                        <div class="text-sm text-base-content/60">IMEI, serial, estado y foto de caja</div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card card-border bg-base-100 shadow-sm">
                        <div class="card-body">
                            <div class="badge badge-accent badge-soft">Ventas</div>
                            <h3 class="card-title text-2xl">Cobro, comision y trazabilidad</h3>
                            <p class="text-base-content/70">
                                Flujos listos para pagos mixtos, lotes vendidos y comisiones por detalle.
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <span class="badge badge-outline">venta_detalles</span>
                                <span class="badge badge-outline">venta_pagos</span>
                                <span class="badge badge-outline">comisiones_vendedores</span>
                                <span class="badge badge-outline">ventas_celulares</span>
                            </div>
                        </div>
                    </div>

                    <div class="card card-border bg-base-100 shadow-sm">
                        <div class="card-body">
                            <div class="badge badge-primary badge-soft">Caja y control</div>
                            <h3 class="card-title text-2xl">Operacion diaria auditable</h3>
                            <p class="text-base-content/70">
                                Aperturas, movimientos, cuentas por pagar y eventos de auditoria en la misma base.
                            </p>
                            <progress class="progress progress-primary" value="84" max="100"></progress>
                            <p class="text-sm text-base-content/60">Base lista para dashboards operativos y administrativos.</p>
                        </div>
                    </div>
                </section>

                <section id="operacion" class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
                    <div class="card bg-neutral text-neutral-content shadow-xl">
                        <div class="card-body">
                            <h3 class="card-title text-3xl">Ruta de implementacion visual</h3>
                            <p class="text-neutral-content/80">
                                La portada ya usa componentes reales de daisyUI para que puedas extender dashboard, login, formularios y tablas con el mismo lenguaje visual.
                            </p>
                            <ul class="steps steps-vertical">
                                <li class="step step-primary">Tema `tecnova` activado por defecto</li>
                                <li class="step step-primary">Plugin `daisyui` agregado al CSS principal</li>
                                <li class="step step-primary">Landing base reemplazada por componentes UI</li>
                                <li class="step">Listo para continuar con auth y panel interno</li>
                            </ul>
                        </div>
                    </div>

                    <div id="control" class="grid gap-4 md:grid-cols-2">
                        <div class="card bg-base-100 shadow-sm">
                            <div class="card-body">
                                <h4 class="card-title">Estados rapidos</h4>
                                <div class="flex flex-wrap gap-2">
                                    <span class="badge badge-success">venta confirmada</span>
                                    <span class="badge badge-warning">cuenta pendiente</span>
                                    <span class="badge badge-info">conteo abierto</span>
                                    <span class="badge badge-secondary">prestamo parcial</span>
                                </div>
                                <div class="divider"></div>
                                <div role="alert" class="alert alert-soft alert-warning">
                                    <span>Los catalogos y migraciones ya pueden alimentar pantallas con componentes consistentes.</span>
                                </div>
                            </div>
                        </div>

                        <div class="card bg-base-100 shadow-sm">
                            <div class="card-body">
                                <h4 class="card-title">Busqueda operativa</h4>
                                <label class="floating-label">
                                    <input type="text" class="input input-bordered w-full" placeholder="Buscar producto o IMEI" />
                                    <span>Buscar producto o IMEI</span>
                                </label>
                                <div class="join w-full">
                                    <button class="btn join-item btn-primary flex-1">Consultar</button>
                                    <button class="btn join-item flex-1">Escanear</button>
                                </div>
                            </div>
                        </div>

                        <div class="card card-border bg-base-100 shadow-sm md:col-span-2">
                            <div class="card-body">
                                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                                    <div>
                                        <h4 class="card-title text-2xl">Siguiente paso sugerido</h4>
                                        <p class="text-base-content/70">Aplicar este mismo sistema visual a auth, dashboard y CRUDs de TecNova.</p>
                                    </div>
                                    <div class="flex gap-2">
                                        <button class="btn btn-primary">Dashboard</button>
                                        <button class="btn btn-outline">Formulario base</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </body>
</html>
