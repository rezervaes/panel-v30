<?php

namespace App\Models\Servicios;

use App\Models\Concerns\HasUuidColumn;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'servicio_id',
    'visible',
    'unitario',
])]
class ConfiguracionServicio extends Model
{
    use HasUuidColumn;

    protected $table = 'ser_config';

    protected function casts(): array
    {
        return [
            'visible' => 'boolean',
            'unitario' => 'boolean',
        ];
    }

    public function servicio(): BelongsTo
    {
        return $this->belongsTo(Servicio::class, 'servicio_id');
    }
}
