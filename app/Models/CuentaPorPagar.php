<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CuentaPorPagar extends Model
{
    use HasFactory;

    protected $table = 'cuentas_por_pagar';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'fecha_origen' => 'datetime',
            'fecha_vencimiento' => 'date',
            'monto_total_bs' => 'decimal:2',
            'saldo_bs' => 'decimal:2',
        ];
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function compra(): BelongsTo
    {
        return $this->belongsTo(Compra::class, 'compra_id');
    }

    public function estadoCuenta(): BelongsTo
    {
        return $this->belongsTo(EstadoCuentaPorPagar::class, 'estado_cuenta_por_pagar_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(PagoCuentaPorPagar::class, 'cuenta_por_pagar_id');
    }
}
