<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoReposicion extends Model
{
    use HasFactory;

    protected $table = 'estados_reposicion';

    protected $guarded = [];
}