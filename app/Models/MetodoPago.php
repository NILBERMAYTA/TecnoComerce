<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MetodoPago extends Model
{
    use HasFactory;

    protected $table = 'metodos_pago';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(VentaPago::class, 'metodo_pago_id');
    }

    public function pagosCuentasPorPagar(): HasMany
    {
        return $this->hasMany(PagoCuentaPorPagar::class, 'metodo_pago_id');
    }
}
