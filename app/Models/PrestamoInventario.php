<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrestamoInventario extends Model
{
    use HasFactory;

    protected $table = 'prestamos_inventario';

    protected $guarded = [];
}