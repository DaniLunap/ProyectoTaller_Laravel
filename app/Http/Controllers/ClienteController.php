<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{

    public function listar()
    {
        $clientes = Cliente::all();
        return view('clientes.listar', compact('clientes'));
    }

    public function formularioCrear()
    {
        return view('clientes.crear');
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'nombre' => 'string',
            'telefono' => 'integer',
        ]);

        Cliente::create($request->all());

        return redirect('/clientes');
    }

    public function editar($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('clientes.editar', compact('cliente'));
    }

    public function actualizar(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'string',
            'telefono' => 'integer',
        ]);

        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->all());

        return redirect('/clientes');
    }

    public function eliminar($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();

        return redirect('/clientes');
    }
}