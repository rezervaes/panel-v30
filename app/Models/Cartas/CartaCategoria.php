<?php

namespace App\Models\Cartas;

use App\Models\Negocio\Negocio;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['uuid', 'carta_id', 'nombre'])]
#[Table('carta_categoria')]
class CartaCategoria extends Model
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

    public function carta(): BelongsTo
    {
        return $this->belongsTo(Carta::class, 'carta_id');
    }

    public function articulos(): HasMany
    {
        return $this->hasMany(CartaArticulo::class, 'categoria_id');
    }
}
