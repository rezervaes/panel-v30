<?php

namespace App\Models\Cartas;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['uuid', 'carta_id', 'label', 'descripcion', 'icono', 'min_sel', 'max_sel'])]
#[Table('preguntas')]
class Pregunta extends Model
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
            'min_sel' => 'integer',
            'max_sel' => 'integer',
        ];
    }

    public function carta(): BelongsTo
    {
        return $this->belongsTo(Carta::class, 'carta_id')->orderBy('id', 'ASC');
    }

    public function opciones(): HasMany
    {
        return $this->hasMany(PreguntaOpcion::class, 'pregunta_id')->orderBy('id', 'ASC');
    }

    public function articulos(): BelongsToMany
    {
        return $this->belongsToMany(CartaArticulo::class, 'articulo_preguntas', 'pregunta_id', 'articulo_id')
            ->using(ArticuloPregunta::class)->withPivot(['id', 'uuid'])->withTimestamps();
    }
}
