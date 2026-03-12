<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relación con paciente
    public function paciente()
    {
        return $this->hasOne(\App\Models\Paciente::class);
    }

    // Crear paciente automáticamente si el role es paciente
    protected static function booted()
    {
        static::created(function ($user) {

            if ($user->role === 'paciente') {

                \App\Models\Paciente::create([
                    'user_id' => $user->id
                ]);

            }

        });
    }
    public function citas()
{
    return $this->hasMany(Cita::class);
}
}