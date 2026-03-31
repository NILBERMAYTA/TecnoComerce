<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoAperturaCaja extends Model
{
    use HasFactory;

    protected $table = 'estados_apertura_caja';

    protected $guarded = [];

    public function aperturas(): HasMany
    {
        return $this->hasMany(AperturaCaja::class, 'estado_apertura_id');
    }
}
