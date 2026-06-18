@extends('layouts.app')

@section('contenido')

<div class="contenedor mb-4">
    <h4 class="mb-3 text-dark fw-normal"><i class="bi bi-search text-danger"></i> Buscar Vehículo por Matrícula</h4>
    <p class="text-muted small">Introduce la matrícula completa para obtener los datos del vehículo.</p>

    <form action="/consultas" method="GET" class="row g-2 align-items-center">
        <div class="col-sm-4">
            <input type="text" name="matricula" class="form-control" placeholder="Ej. 656LMN" value="{{ request('matricula') }}">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Buscar</button>
        </div>
        @if(request('matricula'))
            <div class="col-auto">
                <a href="/consultas" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        @endif
    </form>

    @if(request('matricula'))
        <div class="mt-4">
            @if(isset($vehiculoEncontrado) && count($vehiculoEncontrado) > 0)
                <h5 class="text-success fw-normal mb-3">Vehículo Encontrado:</h5>
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Matrícula</th>
                            <th>Marca</th>
                            <th>Modelo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehiculoEncontrado as $carro)
                            <tr>
                                <td>{{ $carro->id }}</td>
                                <td>{{ $carro->matricula }}</td>
                                <td>{{ $carro->marca }}</td>
                                <td>{{ $carro->modelo }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-warning mt-3 fw-normal" role="alert">
                    No se encontró ningún vehículo con la matrícula "{{ request('matricula') }}".
                </div>
            @endif
        </div>
    @endif

    <div class="contenedor mb-4 mt-5">
        <h4 class="mb-3 text-dark fw-normal"><i class="bi bi-person-lines-fill text-danger"></i> Vehículos por Cliente</h4>
        <p class="text-muted small">Selecciona un cliente para ver la lista completa de sus vehículos registrados.</p>

        <form action="/consultas" method="GET" class="row g-2 align-items-center">
            <div class="col-sm-5">
                <select name="cliente_id" class="form-select">
                    <option value="">-- Selecciona un Cliente --</option>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}" {{ request('cliente_id') == $cliente->id ? 'selected' : '' }}>
                            {{ $cliente->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Ver Vehículos</button>
            </div>
            @if(request('cliente_id'))
                <div class="col-auto">
                    <a href="/consultas" class="btn btn-outline-secondary">Limpiar</a>
                </div>
            @endif
        </form>

        @if(request('cliente_id'))
            <div class="mt-4">
                @if(isset($vehiculosDelCliente) && count($vehiculosDelCliente) > 0)
                    <h5 class="text-success fw-normal mb-3">Vehículos registrados:</h5>
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Matrícula</th>
                                <th>Marca</th>
                                <th>Modelo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vehiculosDelCliente as $auto)
                                <tr>
                                    <td>{{ $auto->id }}</td>
                                    <td>{{ $auto->matricula }}</td>
                                    <td>{{ $auto->marca }}</td>
                                    <td>{{ $auto->modelo }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-warning mt-3 fw-normal" role="alert">
                        Este cliente no tiene ningún vehículo registrado en el sistema todavía.
                    </div>
                @endif
            </div>
        @endif
    </div>
    <a href="/" class="btn btn-secondary">Atrás</a>
    <br>
    <br>
</div>
@endsection