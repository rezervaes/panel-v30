<?php

namespace App\Models\Usuarios;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'usuario_id',
    'servicios',
    'inscripciones',
    'suscripciones',
    'eventos',
    'pagos',
    'pedidos',
    'cobro_tarjeta',
])]
class Modulo extends Model
{
    protected $table = 'usu_modulos';

    protected function casts(): array
    {
        return [
            'servicios' => 'boolean',
            'inscripciones' => 'boolean',
            'suscripciones' => 'boolean',
            'eventos' => 'boolean',
            'pagos' => 'boolean',
            'pedidos' => 'boolean',
            'cobro_tarjeta' => 'boolean',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
