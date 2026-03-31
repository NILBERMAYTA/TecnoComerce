<div class="space-y-6">
    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100/85 p-5 shadow-sm"><p class="text-sm text-base-content/55">Eventos</p><p class="mt-2 text-3xl font-black">{{ $stats['total'] }}</p></div>
        <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100/85 p-5 shadow-sm"><p class="text-sm text-base-content/55">Hoy</p><p class="mt-2 text-3xl font-black">{{ $stats['hoy'] }}</p></div>
        <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100/85 p-5 shadow-sm"><p class="text-sm text-base-content/55">Usuarios con actividad</p><p class="mt-2 text-3xl font-black">{{ $stats['usuarios'] }}</p></div>
    </div>
    <div class="rounded-[1.75rem] border border-base-300/70 bg-base-100/80 p-5 shadow-sm space-y-4">
        <div><h2 class="text-xl font-black sm:text-2xl">Auditoria</h2><p class="mt-2 text-sm text-base-content/65">Consulta de eventos operativos registrados por servicios transaccionales del sistema.</p></div>
        <div class="grid gap-3 lg:grid-cols-3"><input wire:model.live.debounce.250ms="search" type="text" placeholder="Buscar detalle, usuario o registro" class="input input-bordered rounded-2xl" /><select wire:model.live="table" class="select select-bordered rounded-2xl"><option value="">Todas las tablas</option>@foreach($tablas as $tabla)<option value="{{ $tabla }}">{{ $tabla }}</option>@endforeach</select><select wire:model.live="action" class="select select-bordered rounded-2xl"><option value="">Todas las acciones</option>@foreach($acciones as $accion)<option value="{{ $accion }}">{{ $accion }}</option>@endforeach</select></div>
        <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80"><table class="table"><thead><tr><th>Fecha</th><th>Usuario</th><th>Tabla</th><th>Accion</th><th>Detalle</th></tr></thead><tbody>@forelse($eventos as $evento)<tr><td>{{ $evento->fecha_evento?->format('d/m/Y H:i') }}</td><td>{{ $evento->usuario?->name ?: 'Sistema' }}</td><td>{{ $evento->tabla_afectada }} #{{ $evento->registro_id }}</td><td><span class="badge badge-soft">{{ $evento->accion }}</span></td><td>{{ $evento->detalle ?: 'Sin detalle' }}</td></tr>@empty<tr><td colspan="5" class="py-8 text-center text-base-content/55">Todavia no hay eventos registrados.</td></tr>@endforelse</tbody></table></div>
        @if ($eventos->hasPages())<div>{{ $eventos->links() }}</div>@endif
    </div>
</div>
