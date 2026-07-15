<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'usuario', 'rol', 'paginas_permitidas'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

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
            'paginas_permitidas' => 'array',
        ];
    }

    public function proyectos()
    {
        return $this->belongsToMany(Proyecto::class, 'proyecto_user');
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    public function puedeAcceder(Proyecto $proyecto): bool
    {
        return $this->hasRole('dueño') || $this->proyectos->contains($proyecto);
    }
}
