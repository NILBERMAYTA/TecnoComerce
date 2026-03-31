<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VentaDetalleLote extends Model
{
    use HasFactory;

    protected $table = 'venta_detalle_lotes';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'costo_unitario_bs' => 'decimal:2',
            'costo_total_bs' => 'decimal:2',
        ];
    }

    public function ventaDetalle(): BelongsTo
    {
        return $this->belongsTo(VentaDetalle::class, 'venta_detalle_id');
    }

    public function lote(): BelongsTo
    {
        return $this->belongsTo(LoteInventario::class, 'lote_id');
    }
}
