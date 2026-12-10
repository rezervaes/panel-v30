<?php

namespace App\Policies;

use App\Models\Negocio\Negocio;
use App\Models\User;

class NegocioPolicy
{
    public function manage(User $user, Negocio $negocio): bool
    {
        return $negocio->usuario_id === $user->id;
    }
}
