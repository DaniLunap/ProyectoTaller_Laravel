<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoReparacion extends Model
{
    use HasFactory;

    protected $table = 'tipos_reparacion';
    protected $fillable = [
        'nombre', 
        'descripcion'
    ];
}