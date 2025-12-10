<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RubroSolicitado extends Model
{
    /**
     * Nombre de la tabla en la base de datos.
     *
     * @var string
     */
    protected $table = 'pfp_rubros_solicitados';

    /**
     * Campos que pueden asignarse de forma masiva.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'rubro',
        'concepto',
        'monto',
    ];

    /**
     * Casteo de atributos (para asegurar tipos correctos).
     *
     * @var array
     */
    protected $casts = [
        'monto' => 'decimal:2',
    ];

    /**
     * Indica si el modelo debe usar timestamps automáticos.
     *
     * @var bool
     */
    public $timestamps = true;
}
