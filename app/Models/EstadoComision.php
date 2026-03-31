<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoComision extends Model
{
    use HasFactory;

    protected $table = 'estados_comision';

    protected $guarded = [];
}