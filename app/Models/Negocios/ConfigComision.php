<?php

namespace App\Models\Negocios;

use App\Models\Concerns\HasUuidColumn;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'usuario_id',
    'negocio_id',
    'pago_tarjeta_porcentaje',
    'pago_tarjeta_fijo',
    'pago_payer_porcentaje',
    'pago_payer_fijo',
    'retirada',
])]
class ConfigComision extends Model
{
    use HasUuidColumn;

    protected $table = 'config_comisiones';

    protected function casts(): array
    {
        return [
            'pago_tarjeta_porcentaje' => 'decimal:2',
            'pago_tarjeta_fijo' => 'decimal:2',
            'pago_payer_porcentaje' => 'decimal:2',
            'pago_payer_fijo' => 'decimal:2',
            'retirada' => 'decimal:2',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class, 'negocio_id');
    }
}
