<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagoCuentaPorPagar extends Model
{
    use HasFactory;

    protected $table = 'pagos_cuentas_por_pagar';

    protected $guarded = [];
}