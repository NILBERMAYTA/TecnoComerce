<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VentaDetalleLote extends Model
{
    use HasFactory;

    protected $table = 'venta_detalle_lotes';

    protected $guarded = [];
}