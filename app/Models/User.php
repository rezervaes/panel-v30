<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Negocios\ConfigComision;
use App\Models\Negocios\Negocio;
use App\Models\Negocios\RampaSalida;
use App\Models\Usuarios\Modulo;
use App\Models\Usuarios\Suscripcion;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['email', 'password', 'nombre', 'apellido', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function modulos(): HasMany
    {
        return $this->hasMany(Modulo::class, 'usuario_id');
    }

    public function suscripciones(): HasMany
    {
        return $this->hasMany(Suscripcion::class, 'usuario_id');
    }

    public function negocios(): HasMany
    {
        return $this->hasMany(Negocio::class, 'usuario_id');
    }

    public function configuracionesComision(): HasMany
    {
        return $this->hasMany(ConfigComision::class, 'usuario_id');
    }

    public function rampasSalida(): HasMany
    {
        return $this->hasMany(RampaSalida::class, 'usuario_id');
    }
}
