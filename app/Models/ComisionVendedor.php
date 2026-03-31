<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComisionVendedor extends Model
{
    use HasFactory;

    protected $table = 'comisiones_vendedores';

    protected $guarded = [];
}