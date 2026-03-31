<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaMovimientoCaja extends Model
{
    use HasFactory;

    protected $table = 'categorias_movimiento_caja';

    protected $guarded = [];
}