<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $guarded = [];

    public function getNombreAttribute(): string
    {
        return $this->nombre_completo;
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'cliente_id');
    }

    public function prestamosInventario(): HasMany
    {
        return $this->hasMany(PrestamoInventario::class, 'cliente_id');
    }
}
