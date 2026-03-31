<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConteoInventario extends Model
{
    use HasFactory;

    protected $table = 'conteos_inventario';

    protected $guarded = [];
}