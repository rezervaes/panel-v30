<?php

namespace App\Models\Negocio;

use App\Models\Cartas\Carta;

use App\Models\Cartas\Pedido;
use App\Models\Evento\Evento;
use App\Models\Inscripciones\Inscripcion;
use App\Models\Inscripciones\ReservaInscripcion;
use App\Models\Pagos\Liquidacion;
use App\Models\Pagos\Pago;
use App\Models\Suscripciones\ReservaSuscripcion;
use App\Models\Suscripciones\Suscripcion;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['uuid', 'usuario_id', 'nombre', 'direccion', 'slug', 'estado', 'verificado', 'icono', 'banner'])]
#[Table('negocios')]
class Negocio extends Model
{
    use HasUuids, SoftDeletes;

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
            'verificado' => 'boolean',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function empleados(): HasMany
    {
        return $this->hasMany(Empleado::class, 'negocio_id');
    }

    public function horarios(): HasMany
    {
        return $this->hasMany(NegocioHorario::class);
    }

    public function servicios(): HasMany
    {
        return $this->hasMany(Servicio::class, 'negocio_id');
    }

    public function reservasServicios(): HasMany
    {
        return $this->hasMany(ReservaServicio::class, 'negocio_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'negocio_id');
    }

    public function inscripciones(): HasMany
    {
        return $this->hasMany(Inscripcion::class, 'negocio_id');
    }

    public function reservasInscripciones(): HasMany
    {
        return $this->hasMany(ReservaInscripcion::class, 'negocio_id');
    }

    public function suscripciones(): HasMany
    {
        return $this->hasMany(Suscripcion::class, 'negocio_id');
    }

    public function reservasSuscripciones(): HasMany
    {
        return $this->hasMany(ReservaSuscripcion::class, 'negocio_id');
    }

    public function liquidaciones(): HasMany
    {
        return $this->hasMany(Liquidacion::class, 'negocio_id');
    }

    public function cartas(): HasMany
    {
        return $this->hasMany(Carta::class, 'negocio_id');
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class, 'negocio_id');
    }

    public function eventos(): HasMany
    {
        return $this->hasMany(Evento::class, 'negocio_id');
    }
}
