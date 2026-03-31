<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Caja extends Model
{
    use HasFactory;

    protected $table = 'cajas';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
        ];
    }

    public function aperturas(): HasMany
    {
        return $this->hasMany(AperturaCaja::class, 'caja_id');
    }
}
