<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AperturaCaja extends Model
{
    use HasFactory;

    protected $table = 'aperturas_caja';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'fecha_apertura' => 'datetime',
            'fecha_cierre' => 'datetime',
            'monto_inicial_bs' => 'decimal:2',
            'monto_final_sistema_bs' => 'decimal:2',
            'monto_final_fisico_bs' => 'decimal:2',
            'diferencia_bs' => 'decimal:2',
        ];
    }

    public function caja(): BelongsTo
    {
        return $this->belongsTo(Caja::class, 'caja_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function estadoApertura(): BelongsTo
    {
        return $this->belongsTo(EstadoAperturaCaja::class, 'estado_apertura_id');
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoCaja::class, 'apertura_caja_id');
    }

    public function pagosCuentasPorPagar(): HasMany
    {
        return $this->hasMany(PagoCuentaPorPagar::class, 'apertura_caja_id');
    }
}
