<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoVenta extends Model
{
    use HasFactory;

    protected $table = 'estados_venta';

    protected $guarded = [];

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'estado_venta_id');
    }
}
