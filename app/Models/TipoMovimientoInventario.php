<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoMovimientoInventario extends Model
{
    use HasFactory;

    protected $table = 'tipos_movimiento_inventario';

    protected $guarded = [];

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'tipo_movimiento_inventario_id');
    }
}
