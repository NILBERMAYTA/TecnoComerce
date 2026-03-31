<x-layouts.app
    title="Mi perfil"
    heading="Mi perfil"
    subheading="Espacio base del usuario autenticado para datos personales y foto de perfil."
>
    <div class="grid gap-6 xl:grid-cols-[0.95fr_1.05fr]">
        <section class="space-y-6">
            <div class="card border border-base-300/70 bg-base-100/75 shadow-[0_18px_45px_-28px_rgba(15,23,42,0.35)] backdrop-blur transition duration-300 hover:-translate-y-0.5 hover:shadow-[0_24px_52px_-26px_rgba(15,23,42,0.38)]">
                <div class="card-body gap-6">
                    <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                        <div>
                            <div class="badge badge-primary badge-soft">Cuenta</div>
                            <h2 class="card-title mt-3 text-3xl">Datos del usuario</h2>
                            <p class="text-base-content/60">Resumen del perfil operativo para el acceso autenticado.</p>
                        </div>
                        <div class="stats bg-base-200 shadow-none">
                            <div class="stat px-4 py-3">
                                <div class="stat-title">Estado</div>
                                <div class="stat-value text-lg text-success">{{ auth()->user()->activo ? 'Activo' : 'Inactivo' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="rounded-[1.6rem] border border-base-300/70 bg-gradient-to-br from-base-100 to-base-200 px-5 py-4 transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                            <p class="text-[0.7rem] uppercase tracking-[0.3em] text-base-content/40">Nombre</p>
                            <p class="mt-3 text-xl font-bold tracking-tight">{{ auth()->user()->name }}</p>
                        </div>
                        <div class="rounded-[1.6rem] border border-base-300/70 bg-gradient-to-br from-base-100 to-base-200 px-5 py-4 transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                            <p class="text-[0.7rem] uppercase tracking-[0.3em] text-base-content/40">Email</p>
                            <p class="mt-3 text-xl font-bold tracking-tight">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="rounded-[1.6rem] border border-base-300/70 bg-gradient-to-br from-base-100 to-base-200 px-5 py-4 transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                            <p class="text-[0.7rem] uppercase tracking-[0.3em] text-base-content/40">Telefono</p>
                            <p class="mt-3 text-xl font-bold tracking-tight">{{ auth()->user()->telefono ?: 'Sin registrar' }}</p>
                        </div>
                        <div class="rounded-[1.6rem] border border-base-300/70 bg-gradient-to-br from-base-100 to-base-200 px-5 py-4 transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                            <p class="text-[0.7rem] uppercase tracking-[0.3em] text-base-content/40">Rol</p>
                            <p class="mt-3 text-xl font-bold tracking-tight">{{ auth()->user()->getRoleNames()->implode(', ') ?: 'Sin rol' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <aside>
            <livewire:users.avatar-uploader :user="auth()->user()" />
        </aside>
    </div>
</x-layouts.app>
