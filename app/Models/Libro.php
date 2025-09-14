<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
     // Nombre de la tabla en la BD
    protected $table = 'libro';

    // Campos que se pueden llenar en masa
    protected $fillable = [
        'titulo',
        'autor',
    ];
}
