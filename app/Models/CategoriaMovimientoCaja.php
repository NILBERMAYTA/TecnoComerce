<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriaMovimientoCaja extends Model
{
    use HasFactory;

    protected $table = 'categorias_movimiento_caja';

    protected $guarded = [];

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoCaja::class, 'categoria_movimiento_caja_id');
    }
}
