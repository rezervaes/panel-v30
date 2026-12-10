<?php

namespace App\Models\Suscripciones;

use App\Models\Negocio\Negocio;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['uuid', 'negocio_id', 'nombre', 'descripcion', 'icono', 'banner', 'precio', 'modalidad', 'visible'])]
#[Table('suscripciones')]
class Suscripcion extends Model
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
            'visible' => 'boolean',
            'precio' => 'decimal:2',
        ];
    }

    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class, 'negocio_id');
    }

    public function reservas(): Builder
    {
        return ReservaSuscripcion::where('suscripcion->id', $this->id);
    }
}
