<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reparacion;
use App\Models\Vehiculo;
use App\Models\TipoReparacion;
use App\Http\Controllers\Controller;

class ReparacionController extends Controller
{
    public function listar()
    {
        $reparaciones = Reparacion::with(['vehiculo', 'tipoReparacion'])->get();
        return view('reparaciones.listar', compact('reparaciones'));
    }

    public function crear()
    {
        $vehiculos = Vehiculo::all();
        $tipos = TipoReparacion::all();
        return view('reparaciones.crear', compact('vehiculos', 'tipos'));
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'vehiculo_id' => 'required',
            'tipo_reparacion_id' => 'required',
            'fecha' => 'required|date',
            'costo' => 'required|numeric',
            'descripcion' => 'required',
        ]);

        Reparacion::create([
            'vehiculo_id' => $request->vehiculo_id,
            'tipo_reparacion_id' => $request->tipo_reparacion_id,
            'fecha' => $request->fecha,
            'costo' => $request->costo,
            'descripcion' => $request->descripcion,
        ]);

        return redirect('/reparaciones');
    }

    public function editar($id)
    {
        $reparacion = Reparacion::findOrFail($id);
        $vehiculos = Vehiculo::all();
        $tipos = TipoReparacion::all();
        return view('reparaciones.editar', compact('reparacion', 'vehiculos', 'tipos'));
    }

    public function actualizar(Request $request, $id)
    {
        $request->validate([
            'vehiculo_id' => 'required',
            'tipo_reparacion_id' => 'required',
            'fecha' => 'required|date',
            'costo' => 'required|numeric',
            'descripcion' => 'required',
        ]);

        $reparacion = Reparacion::findOrFail($id);
        $reparacion->update([
            'vehiculo_id' => $request->vehiculo_id,
            'tipo_reparacion_id' => $request->tipo_reparacion_id,
            'fecha' => $request->fecha,
            'costo' => $request->costo,
            'descripcion' => $request->descripcion,
        ]);

        return redirect('/reparaciones');
    }

    public function eliminar($id)
    {
        $reparacion = Reparacion::findOrFail($id);
        $reparacion->delete();
        return redirect('/reparaciones');
    }
}