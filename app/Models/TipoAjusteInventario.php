<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoAjusteInventario extends Model
{
    use HasFactory;

    protected $table = 'tipos_ajuste_inventario';

    protected $guarded = [];
}