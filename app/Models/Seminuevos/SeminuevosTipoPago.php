<?php

namespace App\Models\Seminuevos;

use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $id
 * @property string $tipo_evidencia
 * @property string $created_at
 * @property string $updated_at
 * @property integer $iduserCreated
 * @property integer $iduserUpdated
 * @property User $user
 * @property User $user
 */
class SeminuevosTipoPago extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'seminuevos_tipo_pago';

    /**
     * @var array
     */
    protected $fillable = ['tipo_evidencia', 'created_at', 'updated_at', 'iduserCreated', 'iduserUpdated'];


    public function userCreated()
    {
        return $this->belongsTo('App\Models\User', 'iduserCreated');
    }
    
    public function userUpdated()
    {
        return $this->belongsTo('App\Models\User', 'iduserUpdated');
    }
}
