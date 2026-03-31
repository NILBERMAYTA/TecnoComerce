<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Venta;

class VentaPolicy
{
    public function anular(User $user, Venta $venta): bool
    {
        return $user->can('ventas.anular');
    }
}
