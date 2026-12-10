<?php

namespace App\Models\Cartas;

use App\Models\Negocio\Negocio;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['uuid', 'negocio_id', 'nombre', 'visible'])]
#[Table('cartas')]
class Carta extends Model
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
        ];
    }

    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class, 'negocio_id');
    }

    public function categorias(): HasMany
    {
        return $this->hasMany(CartaCategoria::class, 'carta_id');
    }
    
    public function preguntas(): HasMany
    {
        return $this->hasMany(Pregunta::class, 'carta_id');
    }
}
