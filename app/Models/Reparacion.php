<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reparacion extends Model
{
    //
    use HasFactory;
    protected $table = 'reparaciones';

    protected $fillable = ['fecha', 'costo', 'descripcion', 'vehiculo_id', 'tipo_reparacion_id'];

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'vehiculo_id');
    }

    public function tipoReparacion()
    {
        return $this->belongsTo(TipoReparacion::class, 'tipo_reparacion_id');
    }
}
