<?php

namespace App\Models\Evento;

use App\Models\Concerns\HasUuidColumn;
use App\Models\Negocios\Negocio;
use App\Models\Reserva\ReservaEvento;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nombre',
    'descripcion',
    'lugar',
    'fecha',
    'estado',
    'icono',
    'banner',
])]

class Evento extends Model
{
    use HasUuidColumn;

    protected $table = 'eventos';

    protected function casts(): array
    {
        return [
            'estado' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class, 'negocio_id');
    }

    public function entradas(): HasMany
    {
        return $this->hasMany(Entrada::class, 'evento_id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(ReservaEvento::class, 'evento_id');
    }
}
