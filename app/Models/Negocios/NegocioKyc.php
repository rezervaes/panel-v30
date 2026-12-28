<?php

namespace App\Models\Negocios;

use App\Models\Concerns\HasUuidColumn;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'negocio_id',
    'didit_compilance',
    'estado',
])]
class NegocioKyc extends Model
{
    use HasUuidColumn;

    protected $table = 'negocios_kyc';

    protected function casts(): array
    {
        return [
            'didit_compilance' => 'array',
        ];
    }

    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class, 'negocio_id');
    }
}
