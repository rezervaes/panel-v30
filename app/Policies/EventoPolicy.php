<?php

namespace App\Policies;

use App\Models\Evento\Evento;
use App\Models\User;

class EventoPolicy
{
    public function manage(User $user, Evento $evento): bool
    {
        return $evento->negocio?->usuario_id === $user->id;
    }
}
