<?php

namespace App\Models\Seminuevos;

use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $id
 * @property integer $seminuevos_venta_id
 * @property integer $seminuevos_tipo_pago_id
 * @property integer $users_id
 * @property string $documento
 * @property string $created_at
 * @property SeminuevosVentum $seminuevosVentum
 * @property SeminuevosTipoPago $seminuevosTipoPago
 * @property User $user
 */
class SeminuevosEvidenciaPago extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'seminuevos_venta_evidenciapago';

    /**
     * @var array
     */
    protected $fillable = ['seminuevos_venta_id', 'seminuevos_tipo_pago_id', 'monto', 'iduserCreated', 'documento', 'created_at'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function seminuevosVenta()
    {
        return $this->belongsTo('App\Models\Seminuevos\SeminuevosVenta', 'seminuevos_venta_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function seminuevosTipoPago()
    {
        return $this->belongsTo('App\Models\Seminuevos\SeminuevosTipoPago');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function userCreated()
    {
        return $this->belongsTo('App\Models\User', 'iduserCreated');
    }
}
