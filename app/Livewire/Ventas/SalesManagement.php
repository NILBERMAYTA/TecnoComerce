<?php

namespace App\Livewire\Ventas;

use App\Models\CelularUnidad;
use App\Models\Cliente;
use App\Models\MetodoPago;
use App\Models\Producto;
use App\Models\Venta;
use App\Services\CashRegisterService;
use App\Services\SalesService;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;
use Livewire\WithPagination;
use RuntimeException;

class SalesManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showForm = false;
    public ?int $pendingAnnulId = null;
    public ?int $cliente_id = null;
    public string $fecha_venta = '';
    public string $observacion = '';
    public array $detalles = [];
    public array $pagos = [];
    public int $perPage = 10;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('ventas.ver'), 403);
        $this->resetForm();
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('ventas.crear'), 403);
        $this->resetForm();
        $this->showForm = true;
    }

    public function cancelForm(): void
    {
        $this->resetForm();
    }

    public function addDetail(): void
    {
        $this->detalles[] = $this->emptyDetail();
    }

    public function removeDetail(int $index): void
    {
        unset($this->detalles[$index]);
        $this->detalles = array_values($this->detalles);

        if ($this->detalles === []) {
            $this->detalles[] = $this->emptyDetail();
        }
    }

    public function addPayment(): void
    {
        $this->pagos[] = $this->emptyPayment();
    }

    public function removePayment(int $index): void
    {
        unset($this->pagos[$index]);
        $this->pagos = array_values($this->pagos);

        if ($this->pagos === []) {
            $this->pagos[] = $this->emptyPayment();
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function confirmAnnul(int $id): void
    {
        abort_unless(auth()->user()?->can('ventas.anular'), 403);
        $this->pendingAnnulId = $id;
    }

    public function cancelAnnul(): void
    {
        $this->pendingAnnulId = null;
    }

    public function annul(SalesService $service): void
    {
        abort_unless(auth()->user()?->can('ventas.anular'), 403);

        try {
            $service->annul(Venta::query()->with(['estadoVenta', 'detalles.lotes.lote', 'detalles.ventaCelular.celularUnidad.estadoEquipo'])->findOrFail($this->pendingAnnulId));
        } catch (RuntimeException $exception) {
            session()->flash('warning', $exception->getMessage());
            $this->dispatch('toast', message: $exception->getMessage(), type: 'warning');
            $this->pendingAnnulId = null;

            return;
        }

        $message = 'Venta anulada correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->pendingAnnulId = null;
    }

    public function save(SalesService $salesService, CashRegisterService $cashRegisterService): void
    {
        abort_unless(auth()->user()?->can('ventas.crear'), 403);

        $openRegister = $cashRegisterService->getOpenRegisterForUser((int) auth()->id());

        if (! $openRegister) {
            $message = 'Necesitas abrir una caja antes de registrar ventas.';
            session()->flash('warning', $message);
            $this->dispatch('toast', message: $message, type: 'warning');

            return;
        }

        [$header, $details, $payments] = $this->validateSale();

        try {
            $salesService->store($header, $details, $payments, (int) auth()->id(), $openRegister);
        } catch (RuntimeException $exception) {
            session()->flash('warning', $exception->getMessage());
            $this->dispatch('toast', message: $exception->getMessage(), type: 'warning');

            return;
        }

        $message = 'Venta registrada correctamente.';
        session()->flash('success', $message);
        $this->dispatch('toast', message: $message, type: 'success');
        $this->resetForm();
    }

    public function getComputedTotalsProperty(): array
    {
        $subtotal = collect($this->normalizeDetails())->sum(fn ($detail) => ((int) $detail['cantidad']) * ((float) $detail['precio_unitario_bs']));
        $payments = collect($this->normalizePayments())->sum(fn ($payment) => (float) $payment['monto_bs']);

        return [
            'subtotal_bs' => round($subtotal, 2),
            'payments_bs' => round($payments, 2),
            'difference_bs' => round($payments - $subtotal, 2),
        ];
    }

    public function render(CashRegisterService $cashRegisterService)
    {
        $salesQuery = Venta::query()
            ->with(['cliente', 'vendedor', 'estadoVenta', 'pagos.metodoPago', 'detalles.producto'])
            ->when($this->search !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';

                $query->where(function ($innerQuery) use ($term) {
                    $innerQuery
                        ->whereHas('cliente', fn ($clientQuery) => $clientQuery->where('nombre_completo', 'like', $term)->orWhere('documento', 'like', $term))
                        ->orWhereHas('detalles.producto', fn ($productQuery) => $productQuery->where('nombre', 'like', $term)->orWhere('codigo_interno', 'like', $term));
                });
            })
            ->latest('fecha_venta');

        $statsQuery = clone $salesQuery;
        $availableProducts = Producto::query()
            ->withSum('lotes as stock_disponible', 'cantidad_disponible')
            ->where('activo', true)
            ->get()
            ->filter(fn ($product) => (int) ($product->stock_disponible ?? 0) > 0)
            ->values();

        return view('livewire.ventas.sales-management', [
            'ventas' => $salesQuery->paginate($this->perPage),
            'clientes' => Cliente::query()->orderBy('nombre_completo')->get(),
            'productos' => $availableProducts,
            'metodosPago' => MetodoPago::query()->where('activo', true)->orderBy('nombre')->get(),
            'imeiDisponibles' => CelularUnidad::query()->with(['producto', 'estadoEquipo'])->whereHas('estadoEquipo', fn ($query) => $query->where('nombre', 'disponible'))->orderBy('imei_1')->get(),
            'stats' => [
                'total' => (clone $statsQuery)->count(),
                'monto' => (float) ((clone $statsQuery)->sum('total_bs') ?: 0),
                'ganancia' => (float) ((clone $statsQuery)->sum('ganancia_total_bs') ?: 0),
            ],
            'pendingAnnul' => $this->pendingAnnulId ? Venta::query()->with('cliente')->find($this->pendingAnnulId) : null,
            'openRegister' => $cashRegisterService->getOpenRegisterForUser((int) auth()->id()),
        ]);
    }

    private function validateSale(): array
    {
        $details = $this->normalizeDetails();
        $payments = $this->normalizePayments();

        $validated = Validator::make([
            'cliente_id' => $this->cliente_id,
            'fecha_venta' => $this->fecha_venta,
            'observacion' => trim($this->observacion),
            'detalles' => $details,
            'pagos' => $payments,
        ], [
            'cliente_id' => ['nullable', 'exists:clientes,id'],
            'fecha_venta' => ['required', 'date'],
            'observacion' => ['nullable', 'string'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.producto_id' => ['required', 'exists:productos,id'],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1'],
            'detalles.*.precio_unitario_bs' => ['required', 'numeric', 'gt:0'],
            'detalles.*.celular_unidad_id' => ['nullable', 'exists:celulares_unidades,id'],
            'pagos' => ['required', 'array', 'min:1'],
            'pagos.*.metodo_pago_id' => ['required', 'exists:metodos_pago,id'],
            'pagos.*.monto_bs' => ['required', 'numeric', 'gt:0'],
            'pagos.*.referencia' => ['nullable', 'string', 'max:255'],
        ])->validate();

        $preparedDetails = [];

        foreach ($validated['detalles'] as $detail) {
            $product = Producto::query()->findOrFail($detail['producto_id']);
            $quantity = (int) $detail['cantidad'];
            $subtotal = round($quantity * (float) $detail['precio_unitario_bs'], 2);

            if ($product->requiere_imei) {
                if ($quantity !== 1) {
                    throw new RuntimeException('Los productos con IMEI se venden de una unidad a la vez.');
                }

                if (empty($detail['celular_unidad_id'])) {
                    throw new RuntimeException('Debes seleccionar la unidad IMEI para cada producto que lo requiera.');
                }
            }

            $preparedDetails[] = [
                'producto_id' => (int) $detail['producto_id'],
                'cantidad' => $quantity,
                'precio_unitario_bs' => round((float) $detail['precio_unitario_bs'], 2),
                'subtotal_bs' => $subtotal,
                'celular_unidad_id' => $detail['celular_unidad_id'] ? (int) $detail['celular_unidad_id'] : null,
                'foto_caja_venta' => $detail['foto_caja_venta'] ?? null,
                'observacion_imei' => $detail['observacion_imei'] ?? null,
            ];
        }

        $preparedPayments = array_map(fn ($payment) => [
            'metodo_pago_id' => (int) $payment['metodo_pago_id'],
            'monto_bs' => round((float) $payment['monto_bs'], 2),
            'referencia' => $payment['referencia'] !== '' ? $payment['referencia'] : null,
        ], $validated['pagos']);

        $subtotal = round(collect($preparedDetails)->sum('subtotal_bs'), 2);
        $paymentsTotal = round(collect($preparedPayments)->sum('monto_bs'), 2);

        if ($subtotal !== $paymentsTotal) {
            throw new RuntimeException('La suma de pagos debe ser igual al total de la venta.');
        }

        return [[
            'fecha_venta' => $validated['fecha_venta'],
            'cliente_id' => $validated['cliente_id'],
            'subtotal_bs' => $subtotal,
            'descuento_bs' => 0,
            'total_bs' => $subtotal,
            'observacion' => $validated['observacion'] !== '' ? $validated['observacion'] : null,
        ], $preparedDetails, $preparedPayments];
    }

    private function normalizeDetails(): array
    {
        return collect($this->detalles)
            ->map(fn ($detail) => [
                'producto_id' => $detail['producto_id'] ?? null,
                'cantidad' => trim((string) ($detail['cantidad'] ?? '')),
                'precio_unitario_bs' => trim((string) ($detail['precio_unitario_bs'] ?? '')),
                'celular_unidad_id' => $detail['celular_unidad_id'] ?? null,
                'foto_caja_venta' => trim((string) ($detail['foto_caja_venta'] ?? '')),
                'observacion_imei' => trim((string) ($detail['observacion_imei'] ?? '')),
            ])
            ->filter(fn ($detail) => $detail['producto_id'] || $detail['cantidad'] !== '' || $detail['precio_unitario_bs'] !== '')
            ->values()
            ->all();
    }

    private function normalizePayments(): array
    {
        return collect($this->pagos)
            ->map(fn ($payment) => [
                'metodo_pago_id' => $payment['metodo_pago_id'] ?? null,
                'monto_bs' => trim((string) ($payment['monto_bs'] ?? '')),
                'referencia' => trim((string) ($payment['referencia'] ?? '')),
            ])
            ->filter(fn ($payment) => $payment['metodo_pago_id'] || $payment['monto_bs'] !== '' || $payment['referencia'] !== '')
            ->values()
            ->all();
    }

    private function resetForm(): void
    {
        $this->reset(['showForm', 'pendingAnnulId', 'cliente_id', 'observacion']);
        $this->fecha_venta = now()->format('Y-m-d\TH:i');
        $this->detalles = [$this->emptyDetail()];
        $this->pagos = [$this->emptyPayment()];
        $this->resetValidation();
    }

    private function emptyDetail(): array
    {
        return [
            'producto_id' => null,
            'cantidad' => '1',
            'precio_unitario_bs' => '',
            'celular_unidad_id' => null,
            'foto_caja_venta' => '',
            'observacion_imei' => '',
        ];
    }

    private function emptyPayment(): array
    {
        return [
            'metodo_pago_id' => null,
            'monto_bs' => '',
            'referencia' => '',
        ];
    }
}
