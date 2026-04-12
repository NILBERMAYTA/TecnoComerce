@php
    $profileUser = auth()->user()->loadMissing('roles');
    $profileRoleNames = $profileUser->getRoleNames()->implode(', ') ?: 'Sin rol';
@endphp

<x-layouts.app
    title="Mi perfil"
    heading="Mi perfil"
>
    <div class="card border border-base-300/70 bg-base-100 shadow-md transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-xl">
        <div class="card-body gap-8">
            <livewire:users.avatar-uploader :user="$profileUser" :key="'profile-avatar-'.$profileUser->id.'-'.$profileUser->updated_at?->timestamp" />

            <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                <div>
                    <div class="badge badge-primary badge-soft">Cuenta</div>
                    <h2 class="card-title mt-3 text-3xl">Datos del usuario</h2>
                </div>
                <div class="stats bg-base-200 shadow-none">
                    <div class="stat px-4 py-3">
                        <div class="stat-title">Estado</div>
                        <div class="stat-value text-lg {{ $profileUser->activo ? 'text-success' : 'text-error' }}">{{ $profileUser->activo ? 'Activo' : 'Inactivo' }}</div>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="rounded-[1.6rem] border border-base-300/70 bg-base-100 px-5 py-4 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <p class="text-[0.7rem] uppercase tracking-[0.3em] text-base-content/40">Nombre</p>
                    <p class="mt-3 text-xl font-bold tracking-tight">{{ $profileUser->name }}</p>
                </div>
                <div class="rounded-[1.6rem] border border-base-300/70 bg-base-100 px-5 py-4 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <p class="text-[0.7rem] uppercase tracking-[0.3em] text-base-content/40">Email</p>
                    <p class="mt-3 text-xl font-bold tracking-tight">{{ $profileUser->email }}</p>
                </div>
                <div class="rounded-[1.6rem] border border-base-300/70 bg-base-100 px-5 py-4 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <p class="text-[0.7rem] uppercase tracking-[0.3em] text-base-content/40">Telefono</p>
                    <p class="mt-3 text-xl font-bold tracking-tight">{{ $profileUser->telefono ?: 'Sin registrar' }}</p>
                </div>
                <div class="rounded-[1.6rem] border border-base-300/70 bg-base-100 px-5 py-4 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <p class="text-[0.7rem] uppercase tracking-[0.3em] text-base-content/40">Rol</p>
                    <p class="mt-3 text-xl font-bold tracking-tight">{{ $profileRoleNames }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
