<?php

namespace App\Models\Cartas;

use App\Models\Negocio\Negocio;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['uuid', 'negocio_id', 'cliente', 'pedido', 'estado', 'total', 'fecha_recogida'])]
#[Table('pedidos')]
class Pedido extends Model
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
            'cliente' => 'array',
            'pedido' => 'array',
            'total' => 'decimal:2',
            'fecha_recogida' => 'datetime',
        ];
    }

    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class, 'negocio_id');
    }
}
