<?php

namespace App\Models\Servicios;

use App\Models\Concerns\HasUuidColumn;
use App\Models\Negocios\Negocio;
use App\Models\Reserva\ReservaServicio;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'negocio_id',
    'nombre',
    'descripcion',
    'precio',
    'icono',
    'banner',
    'duracion',
])]

class Servicio extends Model
{
    use HasUuidColumn;

    protected $table = 'servicios';

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'verificado' => 'boolean',
        ];
    }

    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class, 'negocio_id');
    }

    public function reservas()
    {
        return ReservaServicio::whereJsonContains('servicio', [
            ['uuid' => $this->uuid],
        ]);
    }

    public function configuraciones(): HasMany
    {
        return $this->hasMany(ConfiguracionServicio::class, 'servicio_id');
    }
}
