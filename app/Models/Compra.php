<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Compra extends Model
{
    use HasFactory;

    protected $table = 'compras';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'fecha_compra' => 'datetime',
            'subtotal_original' => 'decimal:2',
            'subtotal_bs' => 'decimal:2',
            'descuento_bs' => 'decimal:2',
            'total_bs' => 'decimal:2',
        ];
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function moneda(): BelongsTo
    {
        return $this->belongsTo(Moneda::class, 'moneda_id');
    }

    public function tipoCambio(): BelongsTo
    {
        return $this->belongsTo(TipoCambio::class, 'tipo_cambio_id');
    }

    public function estadoCompra(): BelongsTo
    {
        return $this->belongsTo(EstadoCompra::class, 'estado_compra_id');
    }

    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(CompraDetalle::class, 'compra_id');
    }

    public function cuentaPorPagar(): HasOne
    {
        return $this->hasOne(CuentaPorPagar::class, 'compra_id');
    }
}
