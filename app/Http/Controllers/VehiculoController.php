<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehiculo;
use App\Models\Cliente; 
use App\Http\Controllers\Controller;

class VehiculoController extends Controller
{
    // 1. Listar todos los vehículos
    public function listar()
    {
        $vehiculos = Vehiculo::with('cliente')->get();
        return view('vehiculos.listar', compact('vehiculos'));
    }

    // 2. Mostrar formulario de registro
    public function crear()
    {
        $clientes = Cliente::all(); 
        return view('vehiculos.crear', compact('clientes'));
    }

    // 3. Guardar el vehículo en la base de datos
    public function guardar(Request $request)
    {
        $request->validate([
            'matricula' => 'required|unique:vehiculos,matricula',
            'cliente_id' => 'required',
        ]);

        Vehiculo::create([
            'matricula' => $request->matricula,
            'marca' => $request->marca,
            'modelo' => $request->modelo,
            'cliente_id' => $request->cliente_id,
        ]);

        return redirect('/vehiculos');
    }

    // 4. Mostrar formulario de edición
    public function editar($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $clientes = Cliente::all(); 
        return view('vehiculos.editar', compact('vehiculo', 'clientes'));
    }

    // 5. Actualizar los datos del vehículo
    public function actualizar(Request $request, $id)
    {
        $request->validate([
            'matricula' => 'required|unique:vehiculos,matricula,' . $id,
            'cliente_id' => 'required',
        ]);

        $vehiculo = Vehiculo::findOrFail($id);
        $vehiculo->update([
            'matricula' => $request->matricula,
            'marca' => $request->marca,
            'modelo' => $request->modelo,
            'cliente_id' => $request->cliente_id,
        ]);

        return redirect('/vehiculos');
    }

    // 6. Eliminar un vehículo
    public function eliminar($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $vehiculo->delete();

        return redirect('/vehiculos');
    }
}