<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CelularUnidad extends Model
{
    use HasFactory;

    protected $table = 'celulares_unidades';

    protected $guarded = [];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function lote(): BelongsTo
    {
        return $this->belongsTo(LoteInventario::class, 'lote_id');
    }

    public function estadoEquipo(): BelongsTo
    {
        return $this->belongsTo(EstadoEquipo::class, 'estado_equipo_id');
    }
}
