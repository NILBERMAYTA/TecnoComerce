@props([
    'title' => 'TecNova',
    'heading' => 'Panel',
    'subheading' => null,
    'contentWidth' => '7xl',
])

@php
    $user = auth()->user();
    $notifications = [
        [
            'title' => 'Stock minimo detectado',
            'message' => '3 productos necesitan reposicion en inventario.',
            'time' => 'Hace 8 min',
            'tone' => 'warning',
        ],
        [
            'title' => 'Caja abierta',
            'message' => 'La caja principal fue aperturada correctamente.',
            'time' => 'Hace 25 min',
            'tone' => 'info',
        ],
        [
            'title' => 'Venta confirmada',
            'message' => 'Se registro una venta con pago mixto.',
            'time' => 'Hace 1 h',
            'tone' => 'success',
        ],
    ];
    $navigation = [
        [
            'label' => 'Base',
            'items' => [
                ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home'],
                ['route' => 'perfil', 'label' => 'Mi perfil', 'icon' => 'user'],
            ],
        ],
        [
            'label' => 'Fase 0',
            'items' => [
                ['route' => 'usuarios.index', 'label' => 'Usuarios', 'icon' => 'users', 'role' => 'Super Admin'],
                ['route' => 'roles.index', 'label' => 'Roles y permisos', 'icon' => 'shield', 'role' => 'Super Admin'],
            ],
        ],
        [
            'label' => 'Operacion',
            'items' => [
                ['route' => 'productos.index', 'label' => 'Productos', 'icon' => 'box', 'permission' => 'productos.ver'],
                ['route' => 'compras.index', 'label' => 'Compras', 'icon' => 'cart', 'permission' => 'compras.ver'],
                ['route' => 'proveedores.index', 'label' => 'Proveedores', 'icon' => 'truck', 'permission' => 'proveedores.ver'],
                ['route' => 'inventario.index', 'label' => 'Inventario', 'icon' => 'layers', 'permission' => 'inventario.ver'],
                ['route' => 'clientes.index', 'label' => 'Clientes', 'icon' => 'group', 'permission' => 'clientes.ver'],
                ['route' => 'ventas.index', 'label' => 'Ventas', 'icon' => 'chart', 'permission' => 'ventas.ver'],
                ['route' => 'celulares.index', 'label' => 'Celulares', 'icon' => 'device', 'permission' => 'celulares.ver'],
                ['route' => 'caja.index', 'label' => 'Caja', 'icon' => 'wallet', 'permission' => 'caja.movimientos.ver'],
            ],
        ],
        [
            'label' => 'Control',
            'items' => [
                ['route' => 'reportes.index', 'label' => 'Reportes', 'icon' => 'report', 'permission' => 'reportes.ver'],
                ['route' => 'reglas-comision.index', 'label' => 'Reglas comision', 'icon' => 'percent', 'permission' => 'configuracion.gestionar'],
                ['route' => 'configuracion.index', 'label' => 'Configuracion', 'icon' => 'settings', 'permission' => 'configuracion.gestionar'],
            ],
        ],
        [
            'label' => 'Catalogos',
            'items' => [
                ['route' => 'configuracion.categorias-producto.index', 'label' => 'Categorias', 'icon' => 'tag', 'permission' => 'configuracion.gestionar'],
                ['route' => 'configuracion.marcas.index', 'label' => 'Marcas', 'icon' => 'badge', 'permission' => 'configuracion.gestionar'],
                ['route' => 'configuracion.metodos-pago.index', 'label' => 'Metodos de pago', 'icon' => 'wallet', 'permission' => 'configuracion.gestionar'],
                ['route' => 'configuracion.tipos-proveedor.index', 'label' => 'Tipos proveedor', 'icon' => 'truck', 'permission' => 'configuracion.gestionar'],
                ['route' => 'configuracion.monedas.index', 'label' => 'Monedas', 'icon' => 'coin', 'permission' => 'configuracion.gestionar'],
            ],
        ],
    ];

    $icons = [
        'home' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 9.75v9a1.5 1.5 0 0 0 1.5 1.5h3.75v-6h3v6h3.75a1.5 1.5 0 0 0 1.5-1.5v-9"/></svg>',
        'user' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5a7.5 7.5 0 0 1 15 0"/></svg>',
        'users' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a8.96 8.96 0 0 0-12 0"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 11.25a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.625a2.625 2.625 0 1 1-5.25 0"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 18a5.96 5.96 0 0 0-2.246-1.463"/></svg>',
        'shield' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.25 1.8 5.4 2.25 7.5 2.25v5.25c0 4.97-3.354 8.893-7.5 10.5-4.146-1.607-7.5-5.53-7.5-10.5V5.25C6.6 5.25 9.75 4.8 12 3Z"/></svg>',
        'box' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-4.5-9 4.5 9 4.5 9-4.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5V16.5L12 21l9-4.5V7.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 12v9"/></svg>',
        'cart' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386a1.5 1.5 0 0 1 1.465 1.175L6 7.5h12.75a.75.75 0 0 1 .728.932l-1.5 6A.75.75 0 0 1 17.25 15H7.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 18.75a1.125 1.125 0 1 0 0 2.25 1.125 1.125 0 0 0 0-2.25Zm9 0a1.125 1.125 0 1 0 0 2.25 1.125 1.125 0 0 0 0-2.25Z"/></svg>',
        'truck' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25H6.75A2.25 2.25 0 0 1 4.5 15V6.75A2.25 2.25 0 0 1 6.75 4.5h8.25a2.25 2.25 0 0 1 2.25 2.25v1.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 17.25h-1.5m7.5 0H18m3 0v-4.379a1.125 1.125 0 0 0-.33-.795l-2.746-2.746A1.125 1.125 0 0 0 17.129 9H15"/><circle cx="7.875" cy="17.25" r="1.875"/><circle cx="16.875" cy="17.25" r="1.875"/></svg>',
        'layers' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 9 4.5-9 4.5L3 7.5 12 3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m3 12 9 4.5 9-4.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m3 16.5 9 4.5 9-4.5"/></svg>',
        'group' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0-6 0"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 15.75A3.75 3.75 0 1 0 12 8.25a3.75 3.75 0 0 0 0 7.5Zm7.5 2.128a9.37 9.37 0 0 0-3-1.436m-9 0a9.37 9.37 0 0 0-3 1.436M16.5 7.5a3 3 0 1 1 0 6m-9-6a3 3 0 1 0 0 6"/></svg>',
        'chart' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18"/><path stroke-linecap="round" stroke-linejoin="round" d="m7.5 15 3-3 2.25 2.25L18 9"/></svg>',
        'device' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="7" y="2.75" width="10" height="18.5" rx="2.25"/><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 5.75h3"/></svg>',
        'wallet' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 7.5H5.25A2.25 2.25 0 0 0 3 9.75v7.5a2.25 2.25 0 0 0 2.25 2.25H19.5a1.5 1.5 0 0 0 1.5-1.5V9a1.5 1.5 0 0 0-1.5-1.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 13.5h.008v.008H16.5V13.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 7.5V6a1.5 1.5 0 0 1 1.175-1.464l8.25-1.875A1.5 1.5 0 0 1 17.25 4.125V7.5"/></svg>',
        'report' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75h6l3 3v13.5a1.5 1.5 0 0 1-1.5 1.5h-7.5A1.5 1.5 0 0 1 6 20.25V5.25a1.5 1.5 0 0 1 1.5-1.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 3h4m-4-6h6"/></svg>',
        'settings' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317a1.724 1.724 0 0 1 3.35 0 1.724 1.724 0 0 0 2.573 1.066 1.724 1.724 0 0 1 2.352.995 1.724 1.724 0 0 0 1.718 1.193 1.724 1.724 0 0 1 1.132 3.037 1.724 1.724 0 0 0-.528 1.938 1.724 1.724 0 0 1-.995 2.352 1.724 1.724 0 0 0-1.193 1.718 1.724 1.724 0 0 1-3.037 1.132 1.724 1.724 0 0 0-1.938-.528 1.724 1.724 0 0 1-2.352-.995 1.724 1.724 0 0 0-1.718-1.193 1.724 1.724 0 0 1-1.132-3.037 1.724 1.724 0 0 0 .528-1.938 1.724 1.724 0 0 1 .995-2.352 1.724 1.724 0 0 0 1.193-1.718Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>',
        'tag' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75V3.75H14.25L4.5 13.5l6 6 9.75-9.75V6.75h-3Z"/><circle cx="16.125" cy="7.875" r="1.125"/></svg>',
        'badge' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 4.5h9A1.5 1.5 0 0 1 18 6v5.25a6 6 0 1 1-12 0V6A1.5 1.5 0 0 1 7.5 4.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 4.5V3m6 1.5V3"/></svg>',
        'coin' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><ellipse cx="12" cy="7" rx="7" ry="3.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 7v10c0 1.933 3.134 3.5 7 3.5s7-1.567 7-3.5V7"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 12c0 1.933 3.134 3.5 7 3.5s7-1.567 7-3.5"/></svg>',
        'percent' => '<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 4.5-15 15"/><circle cx="7.5" cy="7.5" r="2.25"/><circle cx="16.5" cy="16.5" r="2.25"/></svg>',
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="tecnova">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <title>{{ $title }} | TecNova</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-base-200 text-base-content transition-colors duration-300">
        <x-ui.toast-notifications />

        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-base-200 via-base-100 to-base-300"></div>
            <div class="absolute -left-24 top-0 h-72 w-72 rounded-full bg-primary/12 blur-3xl"></div>
            <div class="absolute right-0 top-24 h-80 w-80 rounded-full bg-secondary/10 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-accent/10 blur-3xl"></div>
        </div>

        <div class="drawer relative z-10 lg:drawer-open">
            <input id="app-sidebar" type="checkbox" class="drawer-toggle" />

            <div class="drawer-content min-h-screen">
                <div class="flex min-h-screen flex-col">
                    <header class="sticky top-0 z-30 px-3 pt-3 lg:px-5 lg:pt-5">
                        <div class="navbar rounded-[1.75rem] border border-base-300/70 bg-base-100/80 px-4 shadow-[0_12px_40px_-22px_rgba(15,23,42,0.35)] backdrop-blur xl:px-5">
                            <div class="navbar-start gap-2 sm:gap-3">
                                <label for="app-sidebar" aria-label="open sidebar" class="btn btn-square btn-ghost rounded-2xl drawer-button">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor" class="size-5">
                                        <path d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z"></path>
                                        <path d="M9 4v16"></path>
                                        <path d="M14 10l2 2l-2 2"></path>
                                    </svg>
                                </label>

                                <div class="space-y-0.5">
                                    <p class="text-[0.68rem] font-medium uppercase tracking-[0.34em] text-base-content/35">TecNova</p>
                                    <h1 class="text-xl font-black tracking-tight sm:text-2xl">{{ $heading }}</h1>
                                </div>
                            </div>

                            <div class="navbar-center hidden flex-1 px-4 lg:flex xl:px-6">
                                <label class="input w-full max-w-md rounded-2xl border-base-300 bg-base-200/70">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" />
                                        <circle cx="11" cy="11" r="6" />
                                    </svg>
                                    <input type="text" placeholder="Buscar modulos, clientes o productos" />
                                </label>
                            </div>

                            <div class="navbar-end gap-2 sm:gap-3">
                                <div class="hidden xl:block">
                                    <div class="badge badge-outline badge-lg border-primary/30 bg-primary/8 px-4 py-4 text-primary">
                                        {{ $user->getRoleNames()->implode(', ') ?: 'Sin rol' }}
                                    </div>
                                </div>

                                <div class="dropdown dropdown-end">
                                    <div tabindex="0" role="button" class="btn btn-ghost btn-square rounded-2xl">
                                        <div class="indicator">
                                            <span class="indicator-item badge badge-primary badge-xs border-0">{{ count($notifications) }}</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 18.75a2.25 2.25 0 0 1-4.5 0" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 9a5.25 5.25 0 1 1 10.5 0v3.188c0 .807.268 1.592.762 2.23l.988 1.282A.75.75 0 0 1 18.406 17H5.594a.75.75 0 0 1-.594-1.3l.988-1.282A3.75 3.75 0 0 0 6.75 12.188V9Z" />
                                            </svg>
                                        </div>
                                    </div>

                                    <div tabindex="0" class="dropdown-content z-20 mt-3 w-80 rounded-[1.5rem] border border-base-300/80 bg-base-100 p-2 shadow-2xl">
                                        <div class="flex items-center justify-between px-3 py-2">
                                            <div>
                                                <p class="text-sm font-semibold">Notificaciones</p>
                                                <p class="text-xs text-base-content/50">{{ count($notifications) }} pendientes</p>
                                            </div>
                                            <span class="badge badge-primary badge-soft">{{ count($notifications) }}</span>
                                        </div>

                                        <ul class="list">
                                            @foreach ($notifications as $notification)
                                                <li class="list-row rounded-2xl border border-base-300/60 bg-base-200/65 px-3 py-3">
                                                    <div class="mt-1">
                                                        <span @class([
                                                            'status status-md',
                                                            'status-warning' => $notification['tone'] === 'warning',
                                                            'status-info' => $notification['tone'] === 'info',
                                                            'status-success' => $notification['tone'] === 'success',
                                                        ])></span>
                                                    </div>
                                                    <div class="list-col-grow">
                                                        <p class="font-medium">{{ $notification['title'] }}</p>
                                                        <p class="mt-1 text-sm text-base-content/65">{{ $notification['message'] }}</p>
                                                    </div>
                                                    <div class="text-xs text-base-content/45">{{ $notification['time'] }}</div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                                <label class="swap swap-rotate btn btn-ghost btn-square rounded-2xl">
                                    <input type="checkbox" class="theme-toggle" aria-label="Cambiar tema" />
                                    <svg
                                        class="swap-on h-6 w-6 fill-current"
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M5.64,17l-.71.71a1,1,0,0,0,0,1.41,1,1,0,0,0,1.41,0l.71-.71A1,1,0,0,0,5.64,17ZM5,12a1,1,0,0,0-1-1H3a1,1,0,0,0,0,2H4A1,1,0,0,0,5,12Zm7-7a1,1,0,0,0,1-1V3a1,1,0,0,0-2,0V4A1,1,0,0,0,12,5ZM5.64,7.05a1,1,0,0,0,.7.29,1,1,0,0,0,.71-.29,1,1,0,0,0,0-1.41l-.71-.71A1,1,0,0,0,4.93,6.34Zm12,.29a1,1,0,0,0,.7-.29l.71-.71a1,1,0,1,0-1.41-1.41L17,5.64a1,1,0,0,0,0,1.41A1,1,0,0,0,17.66,7.34ZM21,11H20a1,1,0,0,0,0,2h1a1,1,0,0,0,0-2Zm-9,8a1,1,0,0,0-1,1v1a1,1,0,0,0,2,0V20A1,1,0,0,0,12,19ZM18.36,17A1,1,0,0,0,17,18.36l.71.71a1,1,0,0,0,1.41,0,1,1,0,0,0,0-1.41ZM12,6.5A5.5,5.5,0,1,0,17.5,12,5.51,5.51,0,0,0,12,6.5Zm0,9A3.5,3.5,0,1,1,15.5,12,3.5,3.5,0,0,1,12,15.5Z" />
                                    </svg>
                                    <svg
                                        class="swap-off h-6 w-6 fill-current"
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M21.64,13a1,1,0,0,0-1.05-.14,8.05,8.05,0,0,1-3.37.73A8.15,8.15,0,0,1,9.08,5.49a8.59,8.59,0,0,1,.25-2A1,1,0,0,0,8,2.36,10.14,10.14,0,1,0,22,14.05,1,1,0,0,0,21.64,13Zm-9.5,6.69A8.14,8.14,0,0,1,7.08,5.22v.27A10.15,10.15,0,0,0,17.22,15.63a9.79,9.79,0,0,0,2.1-.22A8.11,8.11,0,0,1,12.14,19.73Z" />
                                    </svg>
                                </label>

                                <div class="hidden text-right sm:block">
                                    <p class="text-sm font-semibold leading-none">{{ $user->name }}</p>
                                    <p class="mt-1 text-xs text-base-content/50">{{ $user->email }}</p>
                                </div>

                                <div class="dropdown dropdown-end">
                                    <div tabindex="0" role="button" class="btn btn-ghost rounded-2xl px-1.5">
                                        <div class="avatar">
                                            <div class="size-11 overflow-hidden rounded-2xl border border-primary/15 bg-primary text-primary-content shadow-sm">
                                                @if ($user->foto_perfil_url)
                                                    <img src="{{ $user->foto_perfil_url }}" alt="Avatar" class="h-full w-full object-cover" />
                                                @else
                                                    <div class="flex h-full items-center justify-center text-sm font-black tracking-tight">
                                                        {{ $user->initials() }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <ul tabindex="0" class="menu dropdown-content z-20 mt-3 w-72 rounded-[1.5rem] border border-base-300/80 bg-base-100 p-2 shadow-2xl">
                                        <li class="menu-title px-3 py-2">
                                            <span>{{ $user->name }}</span>
                                            <span class="text-[0.7rem] font-normal normal-case tracking-normal text-base-content/50">{{ $user->getRoleNames()->implode(', ') ?: 'Sin rol' }}</span>
                                        </li>
                                        <li><a href="{{ route('perfil') }}">Mi perfil</a></li>
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button class="text-left">Cerrar sesion</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </header>

                    <main class="flex-1 px-3 pb-6 pt-5 sm:px-4 lg:px-5 lg:pb-8 lg:pt-6">
                        <div @class([
                            'mx-auto space-y-6',
                            'max-w-7xl' => $contentWidth === '7xl',
                            'max-w-none' => $contentWidth === 'full',
                        ])>
                            @if ($subheading)
                                <div class="card border border-base-300/70 bg-base-100/70 shadow-[0_16px_45px_-28px_rgba(15,23,42,0.32)] backdrop-blur transition duration-300 hover:-translate-y-0.5 hover:shadow-[0_20px_50px_-26px_rgba(15,23,42,0.35)]">
                                    <div class="card-body px-5 py-5 sm:px-6">
                                        <p class="text-sm leading-7 text-base-content/65 sm:text-base">{{ $subheading }}</p>
                                    </div>
                                </div>
                            @endif

                            <div class="animate-[fade-in_.45s_ease-out]">
                                {{ $slot }}
                            </div>
                        </div>
                    </main>
                </div>
            </div>

            <div class="drawer-side is-drawer-close:overflow-visible">
                <label for="app-sidebar" aria-label="close sidebar" class="drawer-overlay"></label>

                <aside class="border-r border-white/8 bg-neutral text-neutral-content shadow-2xl shadow-neutral/35 is-drawer-close:w-20 is-drawer-open:w-80 transition-[width] duration-300">
                    <div class="flex min-h-full flex-col">
                        <div class="border-b border-white/8 px-4 py-4">
                            <div class="flex items-center gap-3">
                                <div class="avatar avatar-placeholder">
                                    <div class="size-14 overflow-hidden rounded-2xl bg-primary text-primary-content shadow-lg shadow-primary/25">
                                        <span class="text-xl font-black">TN</span>
                                    </div>
                                </div>

                                <div class="is-drawer-close:hidden transition duration-300">
                                    <p class="text-2xl font-black tracking-tight text-white">TecNova</p>
                                    <p class="text-sm text-neutral-content/60">Infraestructura base del sistema</p>
                                </div>
                            </div>
                        </div>

                        <div class="px-3 py-4">
                            <div class="rounded-3xl border border-white/8 bg-white/4 px-3 py-3 is-drawer-close:hidden transition duration-300">
                                <p class="text-[0.68rem] uppercase tracking-[0.28em] text-neutral-content/45">Sesion activa</p>
                                <div class="mt-3 flex items-center gap-3">
                                    <div class="avatar">
                                        <div class="size-10 overflow-hidden rounded-2xl bg-white/10 text-white">
                                            @if ($user->foto_perfil_url)
                                                <img src="{{ $user->foto_perfil_url }}" alt="{{ $user->name }}" class="h-full w-full object-cover" />
                                            @else
                                                <div class="flex h-full items-center justify-center">
                                                    <span class="text-sm font-bold">{{ $user->initials() }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-white">{{ $user->name }}</p>
                                        <p class="truncate text-xs text-neutral-content/55">{{ $user->getRoleNames()->implode(', ') ?: 'Sin rol' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex-1 overflow-y-auto px-3 pb-5">
                            @foreach ($navigation as $section)
                                @php
                                    $visibleItems = collect($section['items'])->filter(function ($item) use ($user) {
                                        if (isset($item['role']) && ! $user->hasRole($item['role'])) {
                                            return false;
                                        }

                                        if (isset($item['permission']) && ! $user->can($item['permission'])) {
                                            return false;
                                        }

                                        return true;
                                    })->values();
                                @endphp

                                @if ($visibleItems->isNotEmpty())
                                    <div class="mb-5">
                                        <div class="px-3 pb-2 pt-2 is-drawer-close:hidden">
                                            <p class="text-[0.68rem] font-semibold uppercase tracking-[0.28em] text-neutral-content/35">
                                                {{ $section['label'] }}
                                            </p>
                                        </div>

                                        <ul class="menu w-full gap-1">
                                            @foreach ($visibleItems as $item)
                                                @php
                                                    $active = request()->routeIs($item['route']);
                                                @endphp
                                                <li>
                                                    <a
                                                        href="{{ route($item['route']) }}"
                                                        data-tip="{{ $item['label'] }}"
                                                        @class([
                                                            'group rounded-2xl px-3 py-3 transition-all duration-300 ease-out',
                                                            'is-drawer-close:tooltip is-drawer-close:tooltip-right justify-center',
                                                            'bg-white text-neutral shadow-md shadow-black/10' => $active,
                                                            'hover:bg-white/8 hover:text-white hover:-translate-y-0.5' => ! $active,
                                                        ])
                                                    >
                                                        <span class="{{ $active ? 'text-primary' : 'text-neutral-content/70 group-hover:text-primary' }} transition-colors duration-300">
                                                            {!! $icons[$item['icon']] ?? $icons['box'] !!}
                                                        </span>
                                                        <span class="is-drawer-close:hidden font-medium">{{ $item['label'] }}</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <div class="border-t border-white/8 px-3 py-3">
                            <div class="is-drawer-close:tooltip is-drawer-close:tooltip-right" data-tip="Alternar sidebar">
                                <label for="app-sidebar" class="btn btn-ghost w-full justify-start rounded-2xl border border-white/8 bg-white/4 text-neutral-content hover:bg-white/10 drawer-button">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 shrink-0 transition-transform duration-300 is-drawer-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.5 7.5 12 15 4.5" />
                                    </svg>
                                    <span class="is-drawer-close:hidden">Contraer menu</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </body>
</html>
