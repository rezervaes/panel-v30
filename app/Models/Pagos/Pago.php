<?php

namespace App\Models\Pagos;

use App\Models\Concerns\HasUuidColumn;
use App\Models\Negocios\Negocio;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'negocio_id',
    'checkout',
    'cliente',
    'referencia',
    'monto',
    'estado',
])]

class Pago extends Model
{
    use HasUuidColumn;

    protected $table = 'pagos';

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    protected function casts(): array
    {
        return [
            'cliente' => 'array',
            'checkout' => 'array',
        ];
    }

    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class, 'negocio_id');
    }

}
