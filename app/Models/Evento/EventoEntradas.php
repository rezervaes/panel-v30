<?php

namespace App\Models\Evento;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'uuid', 'evento_id', 'slug', 'nombre', 'descripcion', 'precio', 'icono', 'banner',
    'visible', 'stockable', 'stock', 'max_compra',
])]
#[Table('eventos_entradas')]
class EventoEntradas extends Model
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
            'stockable' => 'boolean',
            'stock' => 'integer',
            'max_compra' => 'integer',
        ];
    }

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class, 'evento_id');
    }

    public function toppings(): HasMany
    {
        return $this->hasMany(EventoToppings::class, 'entrada_id');
    }
}
