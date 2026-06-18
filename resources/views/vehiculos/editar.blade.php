<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Vehículo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('/estilos.css') }}">
</head>
<body>

@extends('layouts.app') 
@section('contenido')
<div class="contenedor mt-5">
    <h2>Editar Vehículo</h2>

    <form action="/vehiculos/actualizar/{{ $vehiculo->id }}" method="POST">
        @csrf

        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="mb-3">
                    <label for="matricula" class="form-label">Matrícula (Placa):</label>
                    <input type="text" id="matricula" name="matricula" class="form-control" value="{{ old('matricula', $vehiculo->matricula) }}">
                    @error('matricula')
                        <span class="text-danger small">La matrícula es obligatoria.</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="marca" class="form-label">Marca:</label>
                    <input type="text" id="marca" name="marca" class="form-control" value="{{ old('marca', $vehiculo->marca) }}">
                </div>

                <div class="mb-3">
                    <label for="modelo" class="form-label">Modelo:</label>
                    <input type="text" id="modelo" name="modelo" class="form-control" value="{{ old('modelo', $vehiculo->modelo) }}">
                </div>

                <div class="mb-3">
                    <label for="cliente_id" class="form-label">Cambiar Propietario:</label>
                    <select id="cliente_id" name="cliente_id" class="form-select">
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" {{ $vehiculo->cliente_id == $cliente->id ? 'selected' : '' }}>
                                {{ $cliente->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <br>

                <div class="d-flex gap-2 justify-content-center">
                    <button type="submit" class="btn btn-success">Actualizar Vehículo</button>
                    <a href="/vehiculos" class="btn btn-secondary">Cancelar</a>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection

</body>
</html>