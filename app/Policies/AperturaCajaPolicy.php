<?php

namespace App\Policies;

use App\Models\AperturaCaja;
use App\Models\User;

class AperturaCajaPolicy
{
    public function cerrar(User $user, AperturaCaja $aperturaCaja): bool
    {
        return $user->can('caja.cerrar') && $user->id === $aperturaCaja->usuario_id;
    }
}
