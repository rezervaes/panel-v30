<?php

namespace App\Models\Negocios;

use App\Models\Concerns\HasUuidColumn;
use App\Models\Servicios\Servicio;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'negocio_id',
    'estado',
    'cliente',
    'servicio',
    'inicio',
    'fin',
    'monto',
])]

class ReservaServicio extends Model
{
    use HasUuidColumn;

    protected $table = 'ser_reservas';

    protected function casts(): array
    {
        return [
            'cliente' => 'array',
            'servicio' => 'array',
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
}
