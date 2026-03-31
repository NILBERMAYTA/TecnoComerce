<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoConteoInventario extends Model
{
    use HasFactory;

    protected $table = 'estados_conteo_inventario';

    protected $guarded = [];
}