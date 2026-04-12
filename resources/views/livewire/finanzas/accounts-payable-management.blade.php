<div class="space-y-6">
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100/85 p-5 shadow-sm"><p class="text-sm text-base-content/55">Cuentas abiertas</p><p class="mt-2 text-3xl font-black">{{ $stats['cuentas'] }}</p><p class="mt-2 text-sm text-base-content/55">{{ $manualAccounts }} manuales / {{ $linkedPurchases }} desde compras</p></div>
        <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100/85 p-5 shadow-sm"><p class="text-sm text-base-content/55">Saldo pendiente</p><p class="mt-2 text-3xl font-black">Bs {{ number_format($stats['saldo_total'], 2) }}</p><p class="mt-2 text-sm text-base-content/55">Capital aun no pagado a proveedores</p></div>
        <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100/85 p-5 shadow-sm"><p class="text-sm text-base-content/55">Cuentas vencidas</p><p class="mt-2 text-3xl font-black">{{ $stats['vencidas'] }}</p><p class="mt-2 text-sm text-base-content/55">Requieren seguimiento inmediato</p></div>
        <div class="rounded-[1.5rem] border border-base-300/70 bg-base-100/85 p-5 shadow-sm"><p class="text-sm text-base-content/55">Pagos registrados</p><p class="mt-2 text-3xl font-black">Bs {{ number_format($stats['pagado'], 2) }}</p><p class="mt-2 text-sm text-base-content/55">Historial acumulado de pagos</p></div>
    </div>

    <div class="rounded-[1.75rem] border border-base-300/70 bg-base-100/80 p-4 shadow-sm sm:p-5">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-xl font-black sm:text-2xl">Cuentas por pagar</h2>
                <p class="mt-2 text-sm text-base-content/65 sm:text-base">Las compras generan su deuda automaticamente. Desde aqui puedes controlar saldos, vencimientos y pagos a proveedores.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <div class="join rounded-2xl border border-base-300/70 bg-base-200/70 p-1">
                    <button wire:click="setSection('cuentas')" class="btn btn-sm rounded-2xl {{ $section === 'cuentas' ? 'btn-primary' : 'btn-ghost' }}">Cuentas</button>
                    <button wire:click="setSection('pagos')" class="btn btn-sm rounded-2xl {{ $section === 'pagos' ? 'btn-primary' : 'btn-ghost' }}">Pagos</button>
                </div>
                @can('compras.crear')
                    <button wire:click="openCreate" class="btn btn-primary rounded-2xl">Nueva cuenta manual</button>
                @endcan
            </div>
        </div>

        <div class="mt-5 grid gap-4 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="space-y-4">
                <label class="input input-bordered flex items-center gap-2 rounded-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35" /><circle cx="11" cy="11" r="6" /></svg>
                    <input wire:model.live.debounce.250ms="search" type="text" class="grow" placeholder="Buscar proveedor, documento o referencia" />
                </label>

                @if ($section === 'cuentas')
                    <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80">
                        <table class="table">
                            <thead><tr><th>Origen</th><th>Proveedor</th><th>Total / saldo</th><th>Estado</th><th></th></tr></thead>
                            <tbody>
                                @forelse($cuentas as $cuenta)
                                    @php $vencida = $cuenta->fecha_vencimiento && $cuenta->fecha_vencimiento->isPast() && $cuenta->saldo_bs > 0; @endphp
                                    <tr>
                                        <td><div class="font-bold">{{ $cuenta->compra_id ? 'Compra '.($cuenta->compra?->nro_documento ?: '#'.$cuenta->compra_id) : 'Manual #'.$cuenta->id }}</div><div class="text-sm opacity-50">{{ $cuenta->fecha_origen?->format('d/m/Y H:i') }}</div></td>
                                        <td><div>{{ $cuenta->proveedor?->nombre }}</div><div class="text-sm opacity-50">{{ $cuenta->observacion ?: 'Sin observacion' }}</div></td>
                                        <td><div class="font-medium">Bs {{ number_format((float) $cuenta->monto_total_bs, 2) }}</div><div class="text-sm opacity-50">Saldo Bs {{ number_format((float) $cuenta->saldo_bs, 2) }}</div></td>
                                        <td><span class="badge {{ $vencida ? 'badge-error' : 'badge-soft' }}">{{ $vencida ? 'Vencido' : ucfirst($cuenta->estadoCuenta?->nombre ?? 'sin estado') }}</span>@if($cuenta->fecha_vencimiento)<div class="mt-2 text-xs opacity-50">Vence {{ $cuenta->fecha_vencimiento->format('d/m/Y') }}</div>@endif</td>
                                        <td class="text-right"><div class="join join-horizontal">@can('compras.crear')<button wire:click="openPaymentForm({{ $cuenta->id }})" class="btn btn-ghost btn-xs join-item">pagar</button>@endcan @if(!$cuenta->compra_id) @can('compras.editar')<button wire:click="editAccount({{ $cuenta->id }})" class="btn btn-ghost btn-xs join-item">editar</button>@endcan @can('compras.eliminar')<button wire:click="confirmDeleteAccount({{ $cuenta->id }})" class="btn btn-ghost btn-xs join-item text-error">eliminar</button>@endcan @endif</div></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="py-8 text-center text-base-content/55">Todavia no hay cuentas por pagar registradas.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($cuentas->hasPages())
                        <div>{{ $cuentas->links() }}</div>
                    @endif
                @else
                    <div class="overflow-x-auto rounded-[1.5rem] border border-base-300/70 bg-base-100/80">
                        <table class="table">
                            <thead><tr><th>Pago</th><th>Cuenta</th><th>Metodo</th><th>Registrado por</th><th></th></tr></thead>
                            <tbody>
                                @forelse($pagos as $pago)
                                    <tr>
                                        <td><div class="font-bold">Bs {{ number_format((float) $pago->monto_bs, 2) }}</div><div class="text-sm opacity-50">{{ $pago->fecha_pago?->format('d/m/Y H:i') }}</div></td>
                                        <td><div>{{ $pago->cuentaPorPagar?->proveedor?->nombre }}</div><div class="text-sm opacity-50">{{ $pago->referencia ?: 'Sin referencia' }}</div></td>
                                        <td><div>{{ $pago->metodoPago?->nombre ?: 'Sin metodo' }}</div><div class="text-sm opacity-50">{{ $pago->aperturaCaja ? 'Caja #'.$pago->aperturaCaja->id : 'Sin caja' }}</div></td>
                                        <td><div>{{ $pago->registradoPor?->name }}</div><div class="text-sm opacity-50">Cuenta #{{ $pago->cuenta_por_pagar_id }}</div></td>
                                        <td class="text-right">@can('compras.editar')<button wire:click="confirmDeletePayment({{ $pago->id }})" class="btn btn-ghost btn-xs text-error">eliminar</button>@endcan</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="py-8 text-center text-base-content/55">Todavia no hay pagos registrados.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($pagos->hasPages())
                        <div>{{ $pagos->links() }}</div>
                    @endif
                @endif
            </div>

            <div class="space-y-4">
                @if ($showAccountForm)
                    <form wire:submit="saveAccount" class="rounded-[1.5rem] border border-base-300/70 bg-base-100/90 p-5 shadow-sm space-y-4">
                        <div>
                            <h3 class="text-lg font-black">{{ $editing ? 'Editar cuenta manual' : 'Nueva cuenta manual' }}</h3>
                            <p class="mt-1 text-sm text-base-content/60">Para saldos heredados o deudas que no nacieron desde una compra del sistema.</p>
                        </div>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Proveedor</legend><select wire:model="proveedor_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($proveedores as $proveedor)<option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>@endforeach</select>@error('proveedor_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Fecha origen</legend><input wire:model="fecha_origen" type="datetime-local" class="input input-bordered w-full" />@error('fecha_origen')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Monto total Bs</legend><input wire:model="monto_total_bs" type="number" step="0.01" min="0.01" class="input input-bordered w-full" />@error('monto_total_bs')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Fecha vencimiento</legend><input wire:model="fecha_vencimiento" type="date" class="input input-bordered w-full" />@error('fecha_vencimiento')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Observacion</legend><textarea wire:model="observacion" class="textarea textarea-bordered min-h-24"></textarea>@error('observacion')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <div class="flex justify-end gap-3"><button type="button" wire:click="cancelAccountForm" class="btn btn-ghost">Cancelar</button><button type="submit" class="btn btn-primary">{{ $editing ? 'Guardar cambios' : 'Crear cuenta' }}</button></div>
                    </form>
                @endif

                @if ($showPaymentForm && $selectedAccount)
                    <form wire:submit="savePayment" class="rounded-[1.5rem] border border-base-300/70 bg-base-100/90 p-5 shadow-sm space-y-4">
                        <div>
                            <h3 class="text-lg font-black">Registrar pago</h3>
                            <p class="mt-1 text-sm text-base-content/60">{{ $selectedAccount->proveedor?->nombre }} · saldo Bs {{ number_format((float) $selectedAccount->saldo_bs, 2) }}</p>
                        </div>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Fecha pago</legend><input wire:model="fecha_pago" type="datetime-local" class="input input-bordered w-full" />@error('fecha_pago')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Monto Bs</legend><input wire:model="monto_pago_bs" type="number" step="0.01" min="0.01" max="{{ $selectedAccount->saldo_bs }}" class="input input-bordered w-full" />@error('monto_bs')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Metodo de pago</legend><select wire:model="metodo_pago_id" class="select select-bordered w-full"><option value="">Selecciona</option>@foreach($metodosPago as $metodo)<option value="{{ $metodo->id }}">{{ $metodo->nombre }}</option>@endforeach</select>@error('metodo_pago_id')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <fieldset class="fieldset"><legend class="fieldset-legend">Referencia</legend><input wire:model="referencia_pago" type="text" class="input input-bordered w-full" />@error('referencia')<span class="label text-error">{{ $message }}</span>@enderror</fieldset>
                        <label class="flex items-start gap-3 rounded-2xl border border-base-300/70 bg-base-200/60 p-4">
                            <input wire:model="usar_caja_abierta" type="checkbox" class="checkbox checkbox-primary mt-0.5" />
                            <span class="text-sm text-base-content/70">
                                {{ $openRegister ? 'Registrar tambien salida de caja en apertura #'.$openRegister->id : 'Registrar tambien salida de caja. No tienes caja abierta ahora mismo.' }}
                            </span>
                        </label>
                        <div class="flex justify-end gap-3"><button type="button" wire:click="cancelPaymentForm" class="btn btn-ghost">Cancelar</button><button type="submit" class="btn btn-primary">Guardar pago</button></div>
                    </form>
                @endif

                @if (! $showAccountForm && ! $showPaymentForm)
                    <div class="rounded-[1.5rem] border border-dashed border-base-300 bg-base-100/60 p-5 text-sm text-base-content/60">
                        Selecciona una cuenta para pagarla o crea una deuda manual si el saldo no nacio desde compras.
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if ($pendingDeleteAccount)
        <dialog class="modal modal-open"><div class="modal-box rounded-[1.75rem]"><h3 class="text-xl font-black">Eliminar cuenta manual</h3><p class="mt-3 text-base-content/65">Vas a eliminar la cuenta de <span class="font-semibold">{{ $pendingDeleteAccount->proveedor?->nombre }}</span>.</p><div class="modal-action"><button wire:click="cancelDeleteAccount" class="btn btn-ghost">Cancelar</button><button wire:click="deleteAccount" class="btn btn-error">Eliminar</button></div></div></dialog>
    @endif

    @if ($pendingDeletePayment)
        <dialog class="modal modal-open"><div class="modal-box rounded-[1.75rem]"><h3 class="text-xl font-black">Eliminar pago</h3><p class="mt-3 text-base-content/65">Vas a eliminar el pago de <span class="font-semibold">Bs {{ number_format((float) $pendingDeletePayment->monto_bs, 2) }}</span> para <span class="font-semibold">{{ $pendingDeletePayment->cuentaPorPagar?->proveedor?->nombre }}</span>.</p><div class="modal-action"><button wire:click="cancelDeletePayment" class="btn btn-ghost">Cancelar</button><button wire:click="deletePayment" class="btn btn-error">Eliminar</button></div></div></dialog>
    @endif
</div>
