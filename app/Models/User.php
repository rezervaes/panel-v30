<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Negocio\Negocio;
use App\Models\Pagos\Bankouts;
use App\Models\Pagos\CuentaCobro;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'nombre', 'apellido', 'avatar'])]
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

    public function dobleFactor(): HasOne
    {
        return $this->hasOne(DobleFactor::class, 'usuario_id');
    }

    public function negocios(): HasMany
    {
        return $this->hasMany(Negocio::class, 'usuario_id');
    }

    public function cuentasCobro(): HasMany
    {
        return $this->hasMany(CuentaCobro::class, 'usuario_id');
    }
}
