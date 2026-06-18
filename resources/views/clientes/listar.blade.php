<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>
    <link rel="stylesheet" href="{{ asset('estilos.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

@extends('layouts.app')
@section('contenido')
<div class="contenedor" style="max-width: 600px;">
    <h2>Clientes Registrados</h2>

    <a id="btn-anadir" class="btn btn-outline-primary" href="/clientes/crear" class="btn-nuevo">+ Registrar Otro Cliente</a>
    <a href="/" class="btn btn-outline-secondary">Volver al Panel Principal</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>    
        <tbody>
            @foreach ($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->id }}</td>
                    <td>{{ $cliente->nombre }}</td>
                    <td>{{ $cliente->telefono ?? 'Sin teléfono' }}</td>
                    <td>
                        <a class="btn btn-outline-success" href="/clientes/editar/{{ $cliente->id }}">Editar</a>
                        <form action="/clientes/eliminar/{{ $cliente->id }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas eliminar este cliente?');">
                            @csrf
                            <button id='btn' class="btn btn-outline-danger" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
</body>
</html>