<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoConteoInventario extends Model
{
    use HasFactory;

    protected $table = 'estados_conteo_inventario';

    protected $guarded = [];

    public function conteos(): HasMany
    {
        return $this->hasMany(ConteoInventario::class, 'estado_conteo_inventario_id');
    }
}
