<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VentaCelular extends Model
{
    use HasFactory;

    protected $table = 'ventas_celulares';

    protected $guarded = [];

    public function ventaDetalle(): BelongsTo
    {
        return $this->belongsTo(VentaDetalle::class, 'venta_detalle_id');
    }

    public function celularUnidad(): BelongsTo
    {
        return $this->belongsTo(CelularUnidad::class, 'celular_unidad_id');
    }
}
