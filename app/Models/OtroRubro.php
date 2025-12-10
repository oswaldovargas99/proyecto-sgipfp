<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtroRubro extends Model
{
    /** Nombre real de la tabla */
    protected $table = 'pfp_otros_rubros';

    /** Campos permitidos para asignación masiva */
    protected $fillable = [
        'user_id',
        'rubro',
        'concepto',  // ← corregido (antes 'descripcion')
        'monto',
    ];

    /** Activa los timestamps creados en la migración */
    public $timestamps = true;
}
