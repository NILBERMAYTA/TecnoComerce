<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoPrestamoInventario extends Model
{
    use HasFactory;

    protected $table = 'tipos_prestamo_inventario';

    protected $guarded = [];
}