<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoAjusteInventario extends Model
{
    use HasFactory;

    protected $table = 'tipos_ajuste_inventario';

    protected $guarded = [];

    public function ajustes(): HasMany
    {
        return $this->hasMany(AjusteInventario::class, 'tipo_ajuste_inventario_id');
    }
}
