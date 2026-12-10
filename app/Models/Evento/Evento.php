<?php

namespace App\Models\Evento;

use App\Models\Negocio\Negocio;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'uuid', 'negocio_id', 'nombre', 'descripcion', 'banner',
    'visible', 'fecha', 'ciudad', 'direccion', 'pago_online', 'pago_manual',
])]
#[Table('eventos')]
class Evento extends Model
{
    use HasUuids;

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    protected function casts(): array
    {
        return [
            'visible' => 'boolean',
            'fecha' => 'datetime',
            'pago_online' => 'boolean',
            'pago_manual' => 'boolean',
        ];
    }

    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class, 'negocio_id');
    }

    public function entradas(): HasMany
    {
        return $this->hasMany(EventoEntradas::class, 'evento_id');
    }

    public function toppings(): HasMany
    {
        return $this->hasMany(EventoToppings::class, 'evento_id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(EventoReserva::class, 'evento_id');
    }
}
