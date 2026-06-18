<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Reparación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('/estilos.css') }}">
</head>
<body>

@extends('layouts.app')
@section('contenido')

<div class="contenedor mt-5">
    <h2>Editar Registro de Reparación</h2>

    <form action="/reparaciones/actualizar/{{ $reparacion->id }}" method="POST">
        @csrf

        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="mb-3">
                    <label for="vehiculo_id" class="form-label">Vehículo:</label>
                    <select id="vehiculo_id" name="vehiculo_id" class="form-select">
                        @foreach($vehiculos as $vehiculo)
                            <option value="{{ $vehiculo->id }}" {{ $reparacion->vehiculo_id == $vehiculo->id ? 'selected' : '' }}>
                                {{ $vehiculo->matricula }} ({{ $vehiculo->marca }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="tipo_reparacion_id" class="form-label">Tipo de Trabajo:</label>
                    <select id="tipo_reparacion_id" name="tipo_reparacion_id" class="form-select">
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->id }}" {{ $reparacion->tipo_reparacion_id == $tipo->id ? 'selected' : '' }}>
                                {{ $tipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="fecha" class="form-label">Fecha de Ingreso:</label>
                    <input type="date" id="fecha" name="fecha" class="form-control" value="{{ old('fecha', $reparacion->fecha) }}">
                </div>

                <div class="mb-3">
                    <label for="costo" class="form-label">Costo:</label>
                    <input type="number" id="costo" name="costo" class="form-control" value="{{ old('costo', $reparacion->costo) }}">
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción del Trabajo</label>
                    <input type="text" id="descripcion" name="descripcion" class="form-control" value="{{ old('descripcion', $reparacion->descripcion) }}">
                </div>
                <br>

                <div class="d-flex gap-2 justify-content-center">
                    <button type="submit" class="btn btn-success">Actualizar Orden</button>
                    <a href="/reparaciones" class="btn btn-secondary">Cancelar</a>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection

</body>
</html>