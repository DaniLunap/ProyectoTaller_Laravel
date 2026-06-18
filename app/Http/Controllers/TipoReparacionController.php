<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoReparacion; 
use App\Http\Controllers\Controller;

class TipoReparacionController extends Controller
{
    public function listar()
    {
        $tipos = TipoReparacion::all();
        return view('tipos_reparacion.listar', compact('tipos'));
    }

    public function crear()
    {
        return view('tipos_reparacion.crear');
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
        ]);

        TipoReparacion::create([
            'nombre' => $request->nombre,
        ]);

        return redirect('/tipos-reparacion');
    }

    public function editar($id)
    {
        $tipo = TipoReparacion::findOrFail($id);
        return view('tipos_reparacion.editar', compact('tipo'));
    }

    public function actualizar(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required',
        ]);

        $tipo = TipoReparacion::findOrFail($id);
        $tipo->update([
            'nombre' => $request->nombre,
        ]);

        return redirect('/tipos-reparacion');
    }

    public function eliminar($id)
    {
        $tipo = TipoReparacion::findOrFail($id);
        $tipo->delete();

        return redirect('/tipos-reparacion');
    }
}