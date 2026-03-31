<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoCaja extends Model
{
    use HasFactory;

    protected $table = 'movimientos_caja';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'fecha_movimiento' => 'datetime',
            'monto_bs' => 'decimal:2',
        ];
    }

    public function aperturaCaja(): BelongsTo
    {
        return $this->belongsTo(AperturaCaja::class, 'apertura_caja_id');
    }

    public function tipoMovimiento(): BelongsTo
    {
        return $this->belongsTo(TipoMovimientoCaja::class, 'tipo_movimiento_caja_id');
    }

    public function categoriaMovimiento(): BelongsTo
    {
        return $this->belongsTo(CategoriaMovimientoCaja::class, 'categoria_movimiento_caja_id');
    }

    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}
