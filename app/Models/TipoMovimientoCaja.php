<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoMovimientoCaja extends Model
{
    use HasFactory;

    protected $table = 'tipos_movimiento_caja';

    protected $guarded = [];

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoCaja::class, 'tipo_movimiento_caja_id');
    }
}
