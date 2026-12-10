<?php

namespace App\Models\Negocio;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['uuid', 'negocio_id', 'nombre', 'descripcion', 'detalles', 'icono', 'bloqueo_diario', 'precio_base', 'duracion', 'visible'])]
#[Table('servicios')]
class Servicio extends Model
{
    use HasUuids, SoftDeletes;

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
            'bloqueo_diario' => 'boolean',
            'precio_base' => 'decimal:2',
            'visible' => 'boolean',
        ];
    }

    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class, 'negocio_id');
    }

    public function reservas(): Builder
    {
        return ReservaServicio::where('servicio->id', $this->id);
    }
}
