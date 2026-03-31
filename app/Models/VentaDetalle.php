<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VentaDetalle extends Model
{
    use HasFactory;

    protected $table = 'venta_detalles';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'precio_unitario_bs' => 'decimal:2',
            'subtotal_bs' => 'decimal:2',
            'costo_total_bs' => 'decimal:2',
            'ganancia_bruta_bs' => 'decimal:2',
        ];
    }

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function lotes(): HasMany
    {
        return $this->hasMany(VentaDetalleLote::class, 'venta_detalle_id');
    }

    public function ventaCelular(): HasOne
    {
        return $this->hasOne(VentaCelular::class, 'venta_detalle_id');
    }

    public function comisionVendedor(): HasOne
    {
        return $this->hasOne(ComisionVendedor::class, 'venta_detalle_id');
    }
}
