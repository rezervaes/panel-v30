<?php

namespace App\Models\Negocios;

use App\Models\Concerns\HasUuidColumn;
use App\Models\Evento\Evento;
use App\Models\Pagos\Pago;
use App\Models\Reserva\ReservaServicio;
use App\Models\Servicios\Servicio;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'usuario_id',
    'nombre',
    'slug',
    'direccion',
    'c_postal',
    'ciudad',
    'categoria',
    'icono',
    'banner',
])]
class Negocio extends Model
{
    use HasUuidColumn;

    protected $table = 'negocios';

    protected function casts(): array
    {
        return [
            'verificado' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function verificacionesKyc(): HasMany
    {
        return $this->hasMany(NegocioKyc::class, 'negocio_id');
    }

    public function configuracionesComision(): HasMany
    {
        return $this->hasMany(ConfigComision::class, 'negocio_id');
    }

    public function horarios(): HasMany
    {
        return $this->hasMany(NegocioHorario::class);
    }

    public function servicios(): HasMany
    {
        return $this->hasMany(Servicio::class, 'negocio_id')->orderBy('id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(ReservaServicio::class, 'negocio_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'negocio_id');
    }

    public function eventos(): HasMany
    {
        return $this->hasMany(Evento::class, 'negocio_id');
    }
}
