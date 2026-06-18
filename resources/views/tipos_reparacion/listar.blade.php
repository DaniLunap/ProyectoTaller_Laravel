<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipos de Reparación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('/estilos.css') }}">
</head>
<body>

@extends('layouts.app')
@section('contenido')
<div class="contenedor mt-5">
    <h2>Tipos de Reparación Registrados</h2>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="/tipos-reparacion/crear" class="btn btn-outline-primary">+ Registrar Tipo de Reparación</a>
    </div>
    <a href="/" class="btn btn-outline-secondary">Volver al Menú Principal</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del Tipo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tipos as $tipo)
            <tr>
                <td>{{ $tipo->id }}</td>
                <td>{{ $tipo->nombre }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="/tipos-reparacion/editar/{{ $tipo->id }}" class="btn btn-sm btn-outline-success">Editar</a>
                        <form action="/tipos-reparacion/eliminar/{{ $tipo->id }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminarlo?')">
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