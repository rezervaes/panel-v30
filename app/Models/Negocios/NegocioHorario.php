<?php

namespace App\Models\Negocios;

use App\Models\Concerns\HasUuidColumn;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['negocio_id', 'dia', 'inicio', 'fin'])]
class NegocioHorario extends Model
{
    use HasUuidColumn;

    protected $table = 'negocios_horario';

    protected function inicio(): Attribute
    {
        return Attribute::get(fn (string $value) => substr($value, 0, 5));
    }

    protected function fin(): Attribute
    {
        return Attribute::get(fn (string $value) => substr($value, 0, 5));
    }

    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class);
    }
}
