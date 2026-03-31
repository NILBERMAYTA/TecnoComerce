<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoAperturaCaja extends Model
{
    use HasFactory;

    protected $table = 'estados_apertura_caja';

    protected $guarded = [];
}