<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Tipo de Reparación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('/estilos.css') }}">
</head>
<body>

@extends('layouts.app')
@section('contenido')
<div class="contenedor mt-5">
    <h2>Registrar Tipo de Reparación</h2>

    <form action="/tipos-reparacion/guardar" method="POST">
        @csrf

        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="mb-3">
                    <label Improvement for="nombre" class="form-label">Nombre del Tipo:</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" value="{{ old('nombre') }}" >
                    @error('nombre')
                        <span class="text-danger small">El nombre es obligatorio.</span>
                    @enderror
                </div>

                <br>

                <div class="d-flex gap-2 justify-content-center">
                    <button type="submit" class="btn btn-success">Guardar Tipo</button>
                    <a href="/tipos-reparacion" class="btn btn-secondary">Cancelar</a>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection
</body>
</html>