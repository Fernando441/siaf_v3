<?php

namespace App\Models\Seminuevos;

use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $id
 * @property integer $seminuevos_venta_estatus_id
 * @property string $contrato
 * @property string $contrato_act
 * @property string $economico
 * @property string $serie
 * @property string $vehiculo
 * @property string $modelo
 * @property string $placas
 * @property string $estado
 * @property string $kilometraje
 * @property string $transmision
 * @property string $color
 * @property string $pasajeros
 * @property integer $puertas
 * @property string $precio_publico
 * @property string $descripcion
 * @property string $nombre_cliente
 * @property string $correo_cliente
 * @property float $precio_cliente
 * @property integer $telefono_cliente
 * @property integer $estatus_pago
 * @property string $created_at
 * @property string $updated_at
 * @property integer $iduserCreated
 * @property integer $iduserUpdated
 * @property User $user
 * @property SeminuevosVentaEstatus $seminuevosVentaEstatus
 * @property User $user
 */
class SeminuevosVenta extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'seminuevos_venta';

    /**
     * @var array
     */
    protected $fillable = ['seminuevos_venta_estatus_id', 'contrato', 'contrato_act', 'economico', 'serie', 'vehiculo', 'modelo', 'placas', 'estado', 'kilometraje', 'transmision', 'color', 'pasajeros', 'puertas', 'precio_publico', 'descripcion', 'nombre_cliente', 'correo_cliente', 'precio_cliente', 'telefono_cliente', 'estatus_pago', 'created_at', 'updated_at', 'iduserCreated', 'iduserUpdated', 'op_apartado', 'correo_apartado','op_masivo', 'fecha_correo_apartado'];


    public function seminuevosVentaEstatus()
    {
        return $this->belongsTo('App\Models\Seminuevos\SeminuevosEstatus', 'seminuevos_venta_estatus_id');
    }

    public function userCreated()
    {
        return $this->belongsTo('App\Models\User', 'iduserCreated');
    }
    
    public function userUpdated()
    {
        return $this->belongsTo('App\Models\User', 'iduserUpdated');
    }

}
