<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelacionPermisoUsuario extends Model
{
    protected $table = 'relacion_permisos_usuarios';
    protected $fillable = [
        'user_id',
        'permiso_id',
    ];
}
