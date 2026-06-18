<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Vehículos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('/estilos.css') }}">
</head>
<body>
@extends('layouts.app') 
@section('contenido')
<div class="contenedor mt-5">
    <h2>Vehículos Registrados</h2>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="/vehiculos/crear" class="btn btn-outline-primary">+ Registrar Vehículo</a>
        <a href="/" class="btn btn-outline-secondary">Volver al Panel Principal</a>
    </div>

    <table class="table table-striped mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Matrícula</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Propietario / Cliente</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($vehiculos as $vehiculo)
            <tr>
                <td>{{ $vehiculo->id }}</td>
                <td>{{ $vehiculo->matricula }}</td>
                <td>{{ $vehiculo->marca }}</td>
                <td>{{ $vehiculo->modelo }}</td>
                <td>{{ $vehiculo->cliente ? $vehiculo->cliente->nombre : 'Sin dueño' }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="/vehiculos/editar/{{ $vehiculo->id }}" class="btn btn-sm btn-outline-success">Editar</a>
                        <form action="/vehiculos/eliminar/{{ $vehiculo->id }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este vehículo?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
</body>
</html>