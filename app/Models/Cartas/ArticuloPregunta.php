<?php

namespace App\Models\Cartas;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['uuid', 'pregunta_id', 'articulo_id'])]
#[Table('articulo_preguntas')]
class ArticuloPregunta extends Pivot
{
    use HasUuids;

    public $incrementing = true;

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function pregunta(): BelongsTo
    {
        return $this->belongsTo(Pregunta::class, 'pregunta_id');
    }

    public function articulo(): BelongsTo
    {
        return $this->belongsTo(CartaArticulo::class, 'articulo_id');
    }
}
