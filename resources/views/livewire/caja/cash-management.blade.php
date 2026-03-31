<div class="space-y-6">
    <section class="card border border-base-300/70 bg-base-100/85 shadow-xl backdrop-blur">
        <div class="card-body gap-5 sm:gap-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">Caja</h2>
                    <p class="mt-2 text-sm text-base-content/65 sm:text-base">Apertura y cierre de caja por usuario, con registro de cobros y movimientos operativos.</p>
                </div>
                <div class="flex flex-col gap-2 sm:flex-row">
                    @can('caja.abrir')<button wire:click="openOpenForm" class="btn btn-primary rounded-2xl">Abrir caja</button>@endcan
                    @can('caja.movimientos.ver')<button wire:click="openMovementForm" class="btn btn-outline rounded-2xl">Movimiento</button>@endcan
                    @can('caja.cerrar')<button wire:click="openCloseForm" class="btn btn-outline rounded-2xl">Cerrar caja</button>@endcan
                </div>
            </div>

            <div class="grid gap-3 sm:gap-4 xl:grid-cols-[minmax(0,1fr)_24rem]">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Aperturas</div><div class="stat-value text-3xl">{{ $stats['total'] }}</div><div class="stat-desc">historico del usuario</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Abiertas</div><div class="stat-value text-3xl text-success">{{ $stats['abiertas'] }}</div><div class="stat-desc">activas ahora</div></div></div>
                    <div class="stats border border-base-300/60 bg-base-200/60 shadow-sm"><div class="stat px-5 py-4"><div class="stat-title">Movimientos</div><div class="stat-value text-3xl">{{ $stats['movimientos'] }}</div><div class="stat-desc">en caja abierta</div></div></div>
                </div>
                <label class="input input-bordered flex items-center gap-3 rounded-2xl border-base-300 bg-base-100/80">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" /><circle cx="11" cy="11" r="6" /></svg>
                    <input wire:model.live.debounce.250ms="search" type="text" placeholder="Buscar por caja" />
                </label>
            </div>

            @if($openRegister)
                @php($balance = (float) $openRegister->monto_inicial_bs + $openRegister->movimientos->sum(fn ($m) => $m->tipoMovimiento?->nombre === 'egreso' ? -(float) $m->monto_bs : (float) $m->monto_bs))
                <div class="rounded-[1.5rem] border border-success/20 bg-success/8 p-4 sm:p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-xl font-black">Caja abierta: {{ $openRegister->caja?->nombre }}</h3>
                            <p class="mt-1 text-sm text-base-content/65">Desde {{ $openRegister->fecha_apertura?->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="rounded-2xl bg-base-100/80 px-4 py-3 text-right">
                            <p class="text-xs uppercase tracking-[0.22em] text-base-content/45">Balance sistema</p>
                            <p class="mt-2 text-2xl font-black">Bs {{ number_format($balance, 2) }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if($showOpenForm)
                <div class="rounded-[1.5rem] border border-primary/15 bg-primary/5 p-4 shadow-sm sm:p-5">
                    <div class="flex items-center justify-between gap-3"><h3 class="text-xl font-black">Abrir caja</h3><button wire:click="cancelForms" class="btn btn-ghost">Cancelar</button></div>
                    <form wire:submit="openCash" class="mt-5 grid gap-4 md:grid-cols-3">
                        <fieldset class="fieldset"><legend class="fieldset-legend">Caja</legend><select wire:model="caja_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($cajas as $caja)<option value="{{ $caja->id }}">{{ $caja->nombre }}</option>@endforeach</select>@error('caja_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Monto inicial Bs</legend><input wire:model="monto_inicial_bs" type="number" min="0" step="0.01" class="input input-bordered w-full" />@error('monto_inicial_bs')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Observacion</legend><input wire:model="apertura_observacion" class="input input-bordered w-full" />@error('apertura_observacion')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <div class="md:col-span-3 flex justify-end"><button type="submit" class="btn btn-primary rounded-2xl">Abrir</button></div>
                    </form>
                </div>
            @endif

            @if($showMovementForm)
                <div class="rounded-[1.5rem] border border-primary/15 bg-primary/5 p-4 shadow-sm sm:p-5">
                    <div class="flex items-center justify-between gap-3"><h3 class="text-xl font-black">Registrar movimiento</h3><button wire:click="cancelForms" class="btn btn-ghost">Cancelar</button></div>
                    <form wire:submit="addMovement" class="mt-5 grid gap-4 md:grid-cols-3">
                        <fieldset class="fieldset"><legend class="fieldset-legend">Categoria</legend><select wire:model="categoria_movimiento_caja_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($categorias as $categoria)<option value="{{ $categoria->id }}">{{ ucfirst($categoria->nombre) }}</option>@endforeach</select>@error('categoria_movimiento_caja_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Monto Bs</legend><input wire:model="movimiento_monto_bs" type="number" min="0.01" step="0.01" class="input input-bordered w-full" />@error('movimiento_monto_bs')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Descripcion</legend><input wire:model="movimiento_descripcion" class="input input-bordered w-full" />@error('movimiento_descripcion')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <div class="md:col-span-3 flex justify-end"><button type="submit" class="btn btn-primary rounded-2xl">Guardar movimiento</button></div>
                    </form>
                </div>
            @endif

            @if($showCloseForm)
                <div class="rounded-[1.5rem] border border-warning/20 bg-warning/8 p-4 shadow-sm sm:p-5">
                    <div class="flex items-center justify-between gap-3"><h3 class="text-xl font-black">Cerrar caja</h3><button wire:click="cancelForms" class="btn btn-ghost">Cancelar</button></div>
                    <form wire:submit="closeCash" class="mt-5 grid gap-4 md:grid-cols-2">
                        <fieldset class="fieldset"><legend class="fieldset-legend">Monto fisico Bs</legend><input wire:model="monto_final_fisico_bs" type="number" min="0" step="0.01" class="input input-bordered w-full" />@error('monto_final_fisico_bs')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Observacion cierre</legend><input wire:model="cierre_observacion" class="input input-bordered w-full" />@error('cierre_observacion')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <div class="md:col-span-2 flex justify-end"><button type="submit" class="btn btn-warning rounded-2xl">Cerrar caja</button></div>
                    </form>
                </div>
            @endif

            <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80">
                <table class="table">
                    <thead><tr><th>Caja</th><th>Apertura / cierre</th><th>Montos</th><th>Estado</th></tr></thead>
                    <tbody>
                        @forelse($aperturas as $apertura)
                            <tr>
                                <td><div class="font-bold">{{ $apertura->caja?->nombre }}</div><div class="text-sm opacity-50">{{ $apertura->movimientos->count() }} movimientos</div></td>
                                <td><div>{{ $apertura->fecha_apertura?->format('d/m/Y H:i') }}</div><div class="text-sm opacity-50">{{ $apertura->fecha_cierre?->format('d/m/Y H:i') ?: 'Sin cierre' }}</div></td>
                                <td><div>Inicial Bs {{ number_format((float) $apertura->monto_inicial_bs, 2) }}</div><div class="text-sm opacity-50">Final sistema {{ $apertura->monto_final_sistema_bs !== null ? 'Bs '.number_format((float) $apertura->monto_final_sistema_bs, 2) : 'Pendiente' }}</div></td>
                                <td><span class="badge badge-soft">{{ ucfirst($apertura->estadoApertura?->nombre ?? 'sin estado') }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-base-content/55">Todavia no hay aperturas registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($aperturas->hasPages())
                <div class="flex justify-center">{{ $aperturas->links() }}</div>
            @endif
        </div>
    </section>
</div>
