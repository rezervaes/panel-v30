<?php

namespace App\Models\Negocios;

use App\Models\Concerns\HasUuidColumn;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'usuario_id',
    'datos',
])]
class RampaSalida extends Model
{
    use HasUuidColumn;

    protected $table = 'rampas_salida';

    protected function casts(): array
    {
        return [
            'datos' => 'array',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
