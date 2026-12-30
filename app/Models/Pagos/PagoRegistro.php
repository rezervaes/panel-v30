<?php

namespace App\Models\Pagos;

use App\Models\Concerns\HasUuidColumn;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'pago_id',
    'referencia',
    'checkout',
    'neto',
    'contabilizado',
])]

class PagoRegistro extends Model
{
    use HasUuidColumn;

    protected $table = 'pagos_registros';

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    protected function casts(): array
    {
        return [
            'checkout' => 'array',
            'contabilizado' => 'boolean',
        ];
    }

    public function pago(): BelongsTo
    {
        return $this->belongsTo(Pago::class, 'pago_id');
    }
}
