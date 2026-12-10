<?php

namespace App\Models\Evento;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'uuid', 'evento_id', 'entrada_id', 'nombre', 'descripcion', 'precio', 'icono', 'banner',
    'visible', 'stockable', 'stock', 'max_compra',
])]
#[Table('eventos_toppings')]
class EventoToppings extends Model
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

    public function entrada(): BelongsTo
    {
        return $this->belongsTo(EventoEntradas::class, 'entrada_id');
    }
}
