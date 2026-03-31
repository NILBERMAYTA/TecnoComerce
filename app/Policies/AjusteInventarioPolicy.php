<?php

namespace App\Policies;

use App\Models\AjusteInventario;
use App\Models\User;

class AjusteInventarioPolicy
{
    public function crear(User $user): bool
    {
        return $user->can('inventario.ajustar');
    }
}
