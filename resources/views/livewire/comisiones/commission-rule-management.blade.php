<div class="space-y-6">
    <section class="card border border-base-300/70 bg-base-100/85 shadow-xl backdrop-blur">
        <div class="card-body gap-5 sm:gap-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">Reglas de comision</h2>
                    <p class="mt-2 text-sm text-base-content/65 sm:text-base">Tramos de ganancia y porcentaje aplicable para vendedores y detalle de ventas.</p>
                </div>
                <button wire:click="openCreate" class="btn btn-primary w-full rounded-2xl shadow-lg shadow-primary/20 sm:w-auto">Nueva regla</button>
            </div>

            <div class="grid gap-3 sm:gap-4 xl:grid-cols-[minmax(0,1fr)_24rem]">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Reglas</div><div class="stat-value text-3xl">{{ $totalReglas }}</div><div class="stat-desc">tramos definidos</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Activas</div><div class="stat-value text-3xl text-success">{{ $activeReglas }}</div><div class="stat-desc">vigentes</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Max %</div><div class="stat-value text-3xl">{{ number_format($maxPorcentaje, 2) }}</div><div class="stat-desc">comision tope</div></div></div>
                </div>
                <label class="input input-bordered flex items-center gap-3 rounded-2xl border-base-300 bg-base-100/80">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" /><circle cx="11" cy="11" r="6" /></svg>
                    <input wire:model.live.debounce.250ms="search" type="text" placeholder="Buscar regla de comision" />
                </label>
            </div>

            @if ($showForm)
                <div class="rounded-[1.5rem] border border-primary/15 bg-primary/5 p-4 shadow-sm sm:p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"><h3 class="text-xl font-black">{{ $editing ? 'Editar regla' : 'Nueva regla' }}</h3><button wire:click="cancelForm" class="btn btn-ghost rounded-2xl">Cancelar</button></div>
                    <form wire:submit="save" class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        <fieldset class="fieldset md:col-span-2 xl:col-span-3"><legend class="fieldset-legend">Nombre</legend><input wire:model="nombre" class="input input-bordered w-full" />@error('nombre')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Ganancia minima Bs</legend><input wire:model="ganancia_min_bs" type="number" step="0.01" min="0" class="input input-bordered w-full" />@error('ganancia_min_bs')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Ganancia maxima Bs</legend><input wire:model="ganancia_max_bs" type="number" step="0.01" min="0" class="input input-bordered w-full" />@error('ganancia_max_bs')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Porcentaje</legend><input wire:model="porcentaje" type="number" step="0.01" min="0" max="100" class="input input-bordered w-full" />@error('porcentaje')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Vigencia desde</legend><input wire:model="vigencia_desde" type="date" class="input input-bordered w-full" />@error('vigencia_desde')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Vigencia hasta</legend><input wire:model="vigencia_hasta" type="date" class="input input-bordered w-full" />@error('vigencia_hasta')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <div class="md:col-span-2 xl:col-span-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <label class="label cursor-pointer justify-start gap-3 rounded-2xl border border-base-300 bg-base-100 px-4 py-3"><input wire:model="activa" type="checkbox" class="toggle toggle-primary" /><span class="font-medium">{{ $activa ? 'Activa' : 'Inactiva' }}</span></label>
                            <button type="submit" class="btn btn-primary rounded-2xl shadow-lg shadow-primary/20">{{ $editing ? 'Guardar cambios' : 'Crear regla' }}</button>
                        </div>
                    </form>
                </div>
            @endif

            <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80">
                <table class="table">
                    <thead><tr><th>Regla</th><th>Tramo</th><th>Vigencia</th><th>Estado</th><th></th></tr></thead>
                    <tbody>
                        @forelse($reglas as $regla)
                            <tr>
                                <td><div class="font-bold">{{ $regla->nombre }}</div><div class="text-sm opacity-50">{{ number_format((float) $regla->porcentaje, 2) }}%</div></td>
                                <td>Bs {{ number_format((float) $regla->ganancia_min_bs, 2) }} @if($regla->ganancia_max_bs !== null) - Bs {{ number_format((float) $regla->ganancia_max_bs, 2) }} @else en adelante @endif</td>
                                <td><div>{{ optional($regla->vigencia_desde)->format('d/m/Y') }}</div><div class="text-sm opacity-50">{{ $regla->vigencia_hasta ? $regla->vigencia_hasta->format('d/m/Y') : 'Sin cierre' }}</div></td>
                                <td><span class="badge {{ $regla->activa ? 'badge-success badge-soft' : 'badge-ghost' }}">{{ $regla->activa ? 'Activa' : 'Inactiva' }}</span></td>
                                <td class="text-right"><div class="join join-horizontal"><button wire:click="edit({{ $regla->id }})" class="btn btn-ghost btn-xs join-item">editar</button><button wire:click="confirmDelete({{ $regla->id }})" class="btn btn-ghost btn-xs join-item text-error">eliminar</button></div></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-8 text-center text-base-content/55">Todavia no hay reglas de comision registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($reglas->hasPages())
                <div class="flex justify-center">
                    {{ $reglas->links() }}
                </div>
            @endif
        </div>
    </section>
    @if ($pendingDelete)
        <dialog class="modal modal-open"><div class="modal-box rounded-[1.75rem]"><h3 class="text-xl font-black">Eliminar regla</h3><p class="mt-3 text-base-content/65">Vas a eliminar <span class="font-semibold">{{ $pendingDelete->nombre }}</span>.</p><div class="modal-action"><button wire:click="cancelDelete" class="btn btn-ghost">Cancelar</button><button wire:click="delete" class="btn btn-error">Eliminar</button></div></div></dialog>
    @endif
</div>
