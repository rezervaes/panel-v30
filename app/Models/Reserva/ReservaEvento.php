<?php

namespace App\Models\Reserva;

use App\Models\Concerns\HasUuidColumn;
use App\Models\Evento\Evento;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'evento_id',
    'cliente',
    'pedido',
    'validado',
    'estado',
])]

class ReservaEvento extends Model
{
    use HasUuidColumn;

    protected $table = 'eve_reservas';

    protected function casts(): array
    {
        return [
            'cliente' => 'array',
            'pedido' => 'array',
            'visible' => 'boolean',
            'estado' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class, 'evento_id');
    }
}
