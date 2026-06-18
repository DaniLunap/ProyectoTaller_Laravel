<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Cliente;

class Vehiculo extends Model
{
    use HasFactory;

    protected $fillable = ['matricula', 'marca', 'modelo', 'cliente_id'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
    public function reparaciones()
    {
        return $this->hasMany(Reparacion::class);
    }
}
