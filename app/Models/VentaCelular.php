<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VentaCelular extends Model
{
    use HasFactory;

    protected $table = 'ventas_celulares';

    protected $guarded = [];
}