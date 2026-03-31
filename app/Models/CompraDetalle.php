<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CompraDetalle extends Model
{
    use HasFactory;

    protected $table = 'compra_detalles';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'costo_unitario_original' => 'decimal:2',
            'tipo_cambio_aplicado' => 'decimal:4',
            'costo_unitario_bs' => 'decimal:2',
            'subtotal_bs' => 'decimal:2',
        ];
    }

    public function compra(): BelongsTo
    {
        return $this->belongsTo(Compra::class, 'compra_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function moneda(): BelongsTo
    {
        return $this->belongsTo(Moneda::class, 'moneda_id');
    }

    public function lote(): HasOne
    {
        return $this->hasOne(LoteInventario::class, 'compra_detalle_id');
    }
}
