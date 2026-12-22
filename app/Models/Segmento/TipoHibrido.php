<?php

namespace App\Models\Segmento;

use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $id
 * @property integer $id_status_delete
 * @property string $tipo_hibrido
 * @property string $created_at
 * @property string $updated_at
 * @property integer $iduserCreated
 * @property integer $iduserUpdated
 * @property Segmento[] $segmentos
 * @property SiafStatus $siafStatus
 * @property User $user
 * @property User $user
 */
class TipoHibrido extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'segmento_tipo_hibrido';

    /**
     * @var array
     */
    protected $fillable = ['id_status_delete', 'tipo_hibrido', 'created_at', 'updated_at', 'iduserCreated', 'iduserUpdated'];

    public function siafStatus()
    {
        return $this->belongsTo('App\Models\SiafStatus', 'status_delete');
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
