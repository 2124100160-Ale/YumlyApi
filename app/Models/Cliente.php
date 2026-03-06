<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class Cliente extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = ['nombres', 'correo', 'password', 'imagen'];
    protected $hidden = ['password'];

    public function pedidos() {
    return $this->hasMany(Pedido::class);
}
}