<?php

namespace App\Models\Evento;

use App\Models\Concerns\HasUuidColumn;
use App\Models\Negocios\Negocio;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'evento_id',
    'nombre',
    'descripcion',
    'precio',
    'banner',
    'icono',
    'visible',
    'stockable',
    'stock',
])]

class Entrada extends Model
{
    use HasUuidColumn;

    protected $table = 'eventos_entradas';

    protected function casts(): array
    {
        return [
            'visible' => 'boolean',
            'stockable' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class, 'evento_id');
    }
}
