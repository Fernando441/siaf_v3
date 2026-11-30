<?php

namespace App\Models\Seminuevos;


use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $id
 * @property integer $seminuevos_venta_id
 * @property string $fotografia
 * @property string $created_at
 * @property integer $iduserCreated
 * @property User $user
 * @property SeminuevosVentum $seminuevosVentum
 */
class SeminuevosVentaFotografia extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'seminuevos_venta_fotografia';

    /**
     * @var array
     */
    protected $fillable = ['seminuevos_venta_id', 'fotografia', 'created_at', 'iduserCreated'];

    public function userCreated()
    {
        return $this->belongsTo('App\Models\User', 'iduserCreated');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function seminuevosVentum()
    {
        return $this->belongsTo('App\Models\Seminuevos\SeminuevosVenta', 'seminuevos_venta_id');
    }
}
