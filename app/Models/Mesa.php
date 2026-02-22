<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    protected $table = 'mesas';
    protected $fillable = [
        'nombre',
    ];

    public function sesionActiva()
    {
        return $this->hasOne(MesaSesion::class, 'mesa_id')
            ->where('finalizado', false);
    }

    public function mesa_sesiones()
    {
        return $this->hasMany(MesaSesion::class, 'mesa_id');
    }
}
