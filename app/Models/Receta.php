<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta extends Model {
    protected $table = 'recetas';
    public $timestamps = false; 

    // IMPORTANTE: Permitir que estos campos se guarden desde la API
    protected $fillable = [
    'nombre', 'descripcion', 'usuario_id', 'tipo_plato_id', 'origen_id', 'dieta_id', 
    'imagen_uno', 'imagen_dos', 'imagen_tres', 'estado'
];
    // --- RELACIONES ---
    public function usuario() {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function origen() {
        return $this->belongsTo(Origen::class, 'origen_id');
    }

    public function dieta() {
        return $this->belongsTo(Dieta::class, 'dieta_id');
    }

    public function tipoPlato() {
        return $this->belongsTo(TipoPlato::class, 'tipo_plato_id');
    }
}