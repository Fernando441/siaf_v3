<?php

namespace App\Models\Seminuevos;
;

use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $id
 * @property string $nombre_completo
 * @property string $correo_electronico
 * @property string $telefono
 * @property string $mensaje
 * @property string $created_at
 */
class SeminuevosContacto extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'seminuevos_contacto';

    /**
     * @var array
     */
    protected $fillable = ['nombre_completo', 'correo_electronico', 'telefono', 'mensaje', 'op_leido', 'fecha_leido', 'created_at', 'updated_at'];
}
