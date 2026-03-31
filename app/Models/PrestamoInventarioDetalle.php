<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrestamoInventarioDetalle extends Model
{
    use HasFactory;

    protected $table = 'prestamos_inventario_detalles';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'costo_referencia_bs' => 'decimal:2',
        ];
    }

    public function prestamo(): BelongsTo
    {
        return $this->belongsTo(PrestamoInventario::class, 'prestamo_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function estadoReposicion(): BelongsTo
    {
        return $this->belongsTo(EstadoReposicion::class, 'estado_reposicion_id');
    }
}
