<x-layouts.app
    title="Dashboard"
    heading="Dashboard"
    subheading="Fortify, Spatie, layout responsive y navegacion base ya estan conectados para arrancar el sistema por fases."
>
    <div class="grid gap-6 xl:grid-cols-[1.25fr_0.75fr]">
        <section class="space-y-6">
            <div class="stats stats-vertical w-full bg-base-100 shadow-sm lg:stats-horizontal">
                <div class="stat">
                    <div class="stat-title">Usuario</div>
                    <div class="stat-value text-primary">{{ auth()->user()->name }}</div>
                    <div class="stat-desc">{{ auth()->user()->email }}</div>
                </div>
                <div class="stat">
                    <div class="stat-title">Rol activo</div>
                    <div class="stat-value text-secondary">{{ auth()->user()->getRoleNames()->implode(', ') ?: 'Sin rol' }}</div>
                    <div class="stat-desc">Controlado por Spatie Permission</div>
                </div>
                <div class="stat">
                    <div class="stat-title">Permisos visibles</div>
                    <div class="stat-value text-accent">{{ auth()->user()->getAllPermissions()->count() }}</div>
                    <div class="stat-desc">Navegacion filtrada por permisos</div>
                </div>
            </div>

            <div class="card bg-base-100 shadow-sm">
                <div class="card-body">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h2 class="card-title text-2xl">Infraestructura base</h2>
                            <p class="text-base-content/65">La Fase 0 queda integrada antes de construir CRUDs funcionales.</p>
                        </div>
                        <div class="badge badge-primary badge-outline badge-lg">Fase 0</div>
                    </div>

                    <ul class="steps steps-vertical lg:steps-horizontal">
                        <li class="step step-primary">Login Fortify</li>
                        <li class="step step-primary">Roles y permisos</li>
                        <li class="step step-primary">Usuarios</li>
                        <li class="step step-primary">Layout responsive</li>
                    </ul>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div class="card card-border bg-base-100 shadow-sm">
                    <div class="card-body">
                        <div class="badge badge-secondary badge-soft">Navegacion</div>
                        <h3 class="card-title">Sidebar y topbar</h3>
                        <p class="text-base-content/65">El sistema ya tiene estructura global reutilizable para todos los modulos.</p>
                        <div class="card-actions justify-start">
                            <a href="{{ route('perfil') }}" wire:navigate class="btn btn-secondary btn-sm">Ir a perfil</a>
                        </div>
                    </div>
                </div>

                <div class="card card-border bg-base-100 shadow-sm">
                    <div class="card-body">
                        <div class="badge badge-accent badge-soft">Uploads</div>
                        <h3 class="card-title">Storage integrado</h3>
                        <p class="text-base-content/65">Usuarios y productos ya tienen base para guardar objetos en storage y solo metadata en BD.</p>
                        <div class="card-actions justify-start">
                            @can('productos.ver')
                                <a href="{{ route('productos.index') }}" wire:navigate class="btn btn-accent btn-sm">Ir a productos</a>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <aside class="space-y-6">
            <div class="card bg-neutral text-neutral-content shadow-xl">
                <div class="card-body">
                    <h2 class="card-title text-2xl">Orden recomendado</h2>
                    <div class="overflow-x-auto">
                        <table class="table table-sm">
                            <tbody>
                                <tr>
                                    <td class="font-semibold">Fase 0</td>
                                    <td>Login, roles, usuarios, layout</td>
                                </tr>
                                <tr>
                                    <td class="font-semibold">Fase 1</td>
                                    <td>Productos, compras, proveedores, inventario</td>
                                </tr>
                                <tr>
                                    <td class="font-semibold">Fase 2</td>
                                    <td>Clientes, ventas, celulares, caja</td>
                                </tr>
                                <tr>
                                    <td class="font-semibold">Fase 3</td>
                                    <td>Reportes, configuracion y reglas finas</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card bg-base-100 shadow-sm">
                <div class="card-body">
                    <h2 class="card-title">Accesos rapidos</h2>
                    <div class="flex flex-wrap gap-3">
                        @can('usuarios.ver')
                            <a href="{{ route('usuarios.index') }}" wire:navigate class="btn btn-outline btn-sm">Usuarios</a>
                        @endcan
                        @can('productos.ver')
                            <a href="{{ route('productos.index') }}" wire:navigate class="btn btn-outline btn-sm">Productos</a>
                        @endcan
                        @can('compras.ver')
                            <a href="{{ route('compras.index') }}" wire:navigate class="btn btn-outline btn-sm">Compras</a>
                        @endcan
                        @can('ventas.ver')
                            <a href="{{ route('ventas.index') }}" wire:navigate class="btn btn-outline btn-sm">Ventas</a>
                        @endcan
                        @can('reportes.ver')
                            <a href="{{ route('reportes.index') }}" wire:navigate class="btn btn-outline btn-sm">Reportes</a>
                        @endcan
                    </div>
                </div>
            </div>
        </aside>
    </div>
</x-layouts.app>
