<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class ConsultaController extends Controller
{
    public function index(Request $request)
    {
        $reparacionesPorTipo = DB::select("
            SELECT tipos_reparacion.nombre, COUNT(reparaciones.id) as total 
            FROM reparaciones 
            JOIN tipos_reparacion ON reparaciones.tipo_reparacion_id = tipos_reparacion.id 
            GROUP BY tipos_reparacion.nombre
        ");

        $matricula = $request->input('matricula');
        $vehiculoEncontrado = null;

        if ($matricula) {
            $vehiculoEncontrado = DB::select("
                SELECT id, matricula, marca, modelo
                FROM vehiculos 
                WHERE matricula = ?
            ", [$matricula]);
        }

        $clientes = DB::select("SELECT id, nombre FROM clientes ORDER BY nombre ASC");

        $clienteSeleccionado = $request->input('cliente_id');
        $vehiculosDelCliente = null;

        if ($clienteSeleccionado) {
        $vehiculosDelCliente = DB::select("
            SELECT vehiculos.id, vehiculos.matricula, vehiculos.marca, vehiculos.modelo 
            FROM vehiculos
            JOIN clientes ON vehiculos.cliente_id = clientes.id
            WHERE clientes.id = ?
        ", [$clienteSeleccionado]);
    }

        return view('consultas', compact('reparacionesPorTipo', 'vehiculoEncontrado', 'clientes', 'vehiculosDelCliente'));
    }

}
