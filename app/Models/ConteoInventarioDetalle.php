<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConteoInventarioDetalle extends Model
{
    use HasFactory;

    protected $table = 'conteos_inventario_detalles';

    protected $guarded = [];
}