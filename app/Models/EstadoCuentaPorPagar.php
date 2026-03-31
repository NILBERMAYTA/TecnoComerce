<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoCuentaPorPagar extends Model
{
    use HasFactory;

    protected $table = 'estados_cuenta_por_pagar';

    protected $guarded = [];
}