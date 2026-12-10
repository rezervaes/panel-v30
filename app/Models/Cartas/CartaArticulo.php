<?php

namespace App\Models\Cartas;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['uuid', 'categoria_id', 'nombre', 'descripcion', 'icono', 'precio', 'visible'])]
#[Table('carta_articulo')]
class CartaArticulo extends Model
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
            'precio' => 'decimal:2',
            'visible' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CartaCategoria::class, 'categoria_id');
    }

    public function preguntas(): BelongsToMany
    {
        return $this->belongsToMany(Pregunta::class, 'articulo_preguntas', 'articulo_id', 'pregunta_id')
            ->using(ArticuloPregunta::class)->withPivot(['id', 'uuid'])->withTimestamps();
    }
}
