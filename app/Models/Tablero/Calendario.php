<?php

namespace App\Models\Tablero;

use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $id
 * @property string $fecha
 * @property string $titulo
 * @property string $descripcion
 * @property string $grupo
 * @property string $created_at
 * @property string $updated_at
 * @property integer $iduserCreated
 * @property integer $iduserUpdated
 * @property User $user
 * @property User $user
 */
class Calendario extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'calendario';

    /**
     * @var array
     */
    protected $fillable = ['fecha', 'titulo', 'descripcion', 'grupo', 'created_at', 'updated_at', 'iduserCreated', 'iduserUpdated'];

    public function userCreated()
    {
        return $this->belongsTo('App\Models\User', 'iduserCreated');
    }
    
    public function userUpdated()
    {
        return $this->belongsTo('App\Models\User', 'iduserUpdated');
    }
}
