<x-layouts.app
    title="Roles y permisos"
    heading="Roles y permisos"
    subheading="Consolidado de la integracion de Spatie Permission para la infraestructura base."
>
    <div class="grid gap-6 xl:grid-cols-[1fr_0.8fr]">
        <section class="space-y-6">
            <div class="overflow-x-auto rounded-box border border-base-300 bg-base-100 shadow-sm">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Rol</th>
                            <th>Permisos</th>
                            <th>Descripcion</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (\App\Models\Role::query()->with('permissions')->orderBy('name')->get() as $role)
                            <tr>
                                <td class="font-semibold">{{ $role->name }}</td>
                                <td>{{ $role->permissions->count() }}</td>
                                <td>{{ $role->descripcion }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="space-y-6">
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title">Estado actual</h3>
                    <div class="flex flex-wrap gap-2">
                        <span class="badge badge-primary badge-soft">Super Admin</span>
                        <span class="badge badge-secondary badge-soft">Admin</span>
                        <span class="badge badge-accent badge-soft">Vendedor</span>
                    </div>
                    <p class="text-sm text-base-content/65">Las rutas y la navegacion ya se filtran segun permisos y roles.</p>
                </div>
            </div>
        </aside>
    </div>
</x-layouts.app>
