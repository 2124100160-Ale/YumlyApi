<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // <--- IMPORTANTE

class Administrador extends Authenticatable
{
    use HasApiTokens, Notifiable; // <--- IMPORTANTE

    protected $table = 'administradores';
    public $timestamps = false;

    protected $fillable = [
        'nombres', 'apellidos', 'correo', 'usuario', 'contraseña', 'imagen', 'rol', 'estado'
    ];
}