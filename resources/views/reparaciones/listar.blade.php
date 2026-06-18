@extends('layouts.app')

@section('contenido')
<div class="contenedor mt-4">
    <h2>Historial de Reparaciones</h2>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a class="btn btn-outline-primary" href="/reparaciones/crear">+ Registrar Trabajo</a>
        <a href="/" class="btn btn-outline-secondary">Panel Principal</a>
    </div>

    <table class="table align-middle mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th class="text-nowrap">Fecha</th>
            <th>Vehículo (Matrícula)</th>
            <th>Tipo de Reparación</th>
            <th>Descripción</th>
            <th>Costo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($reparaciones as $reparacion)
        <tr>
            <td>{{ $reparacion->id }}</td>
            <td class="text-nowrap">{{ $reparacion->fecha }}</td>
            
            <td>{{ $reparacion->vehiculo->matricula ?? $reparacion->vehiculo_id }}</td>
            <td>{{ $reparacion->tipoReparacion->nombre ?? $reparacion->tipo_id }}</td>
            
            <td>{{ $reparacion->descripcion }}</td>
            <td>{{ $reparacion->costo }}</td>
            <td>
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-success" href="/reparaciones/editar/{{ $reparacion->id }}">Editar</a>
                    <form action="/reparaciones/eliminar/{{ $reparacion->id }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas eliminarlo?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger" type="submit">Eliminar</button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection