<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'apellidos',
        'dni',
        'email',
        'password',
        'rol',
        'domicilio',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'rol' => 'string',
    ];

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
            'rol' => 'string',
        ];
    }

    /**
     * Check if the user is a citizen
     *
     * @return bool
     */
    public function isCiudadano(): bool
    {
        return $this->rol === 'ciudadano';
    }

    /**
     * Check if the user is municipal control staff
     *
     * @return bool
     */
    public function isControlMunicipal(): bool
    {
        return $this->rol === 'control_municipal';
    }

    /**
     * Check if the user is serenazgo personnel
     *
     * @return bool
     */
    public function isSerenazgo(): bool
    {
        return $this->rol === 'serenazgo';
    }

    /**
     * Check if the user has a specific role
     *
     * @param string $role
     * @return bool
     */
    public function hasRole(string $role): bool
    {
        return $this->rol === $role;
    }

    /**
     * Relación con el modelo Unidad.
     */
    public function unidades()
    {
        return $this->hasMany(Unidad::class, 'usuario_id');
    }
}
