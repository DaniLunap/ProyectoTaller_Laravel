<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Sistema de Reparaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('/estilos.css') }}">
</head>
<body>
@extends('layouts.app') 
@section('contenido')

<div class="contenedor mt-5">
    <div class="text-center p-4 mb-4 bg-azul-noche rounded shadow-sm">
        <h1 class="h3 mb-1"> Sistema de Gestión de Taller Automotriz</h1>
        <p class="mb-0 text-muted-light small text-white-50">Panel de Control</p>
    </div>

    <div class="row g-4 mt-2">
        
        <div class="col-md-6">
            <div class="card h-100 tarjeta-menu">
                <img src="https://www.icrc.org/sites/default/files/styles/desktop_full/public/document/image/ois_el_salvador_taller-min.jpg.webp?h=92229be0&itok=Jr6f3x_F" class="card-img-custom" alt="Clientes">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="card-title text-dark font-weight-bold">Gestión de Clientes</h5>
                        <p class="card-text text-muted">Registra nuevos clientes, edita sus datos de contacto y administra el listado general de usuarios del taller.</p>
                    </div>
                    <div class="mt-3">
                        <a href="/clientes" class="btn btn-taller w-100 mb-2 btn-pers">Ver Listado de Clientes</a>
                        <a href="/clientes/crear" class="btn btn-outline-success w-100 btn-sm"> Registrar Cliente</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100 tarjeta-menu">
                <img src="https://media.istockphoto.com/id/1347150429/es/foto/mec%C3%A1nico-profesional-trabajando-en-el-motor-del-coche-en-el-garaje.jpg?s=612x612&w=0&k=20&c=hJdl6vyH7go842-F2-vnyueNQwlOMY-en-oSJOWKfqM=" class="card-img-custom" alt="">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="card-title text-dark font-weight-bold">Tipos de Reparación</h5>
                        <p class="card-text text-muted">Configura las categorías de trabajos del taller (Mantenimientos, colisiones, reparaciones de motor, etc.).</p>
                    </div>
                    <div class="mt-3">
                        <a href="/tipos-reparacion" class="btn btn-taller w-100 mb-2 btn-pers">Ver Tipos Registrados</a>
                        <a href="/tipos-reparacion/crear" class="btn btn-outline-success w-100 btn-sm"> Nuevo Tipo</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100 tarjeta-menu">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTBTQtB-Fh3qc6ix8wUTCRXCSi_1O_vRzmqy_CK6tKKRN-C7rXTFWoFSdY&s=10" class="card-img-custom" alt="Mecánica">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="card-title text-dark font-weight-bold ">Control de Vehículos</h5>
                        <p class="card-text text-muted">Administra las movilidades enlazadas a tus clientes (Matrículas, modelos, marcas y dueños).</p>
                    </div>
                    <div class="mt-3">
                        <a href="/vehiculos" class="btn btn-taller w-100 mb-2 btn-pers">Ver Vehículos Registrados</a>
                        <a href="/vehiculos/crear" class="btn btn-outline-success w-100 btn-sm"> Registrar Vehículo</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100 tarjeta-menu">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSBqX_hHxq4JaFRZgmxv2xFHqvM-jkv0qmWP0IhgqWUtg&s=10" class="card-img-custom" alt="Vehículos">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="card-title text-dark font-weight-bold">Gestión de Reparaciones</h5>
                        <p class="card-text text-muted">Controla las órdenes de trabajo del taller, asigna costos, maneja fechas de ingreso y asocia cada reparación a su respectivo vehículo.</p>
                    </div>
                    <div class="mt-3">
                        <a href="/reparaciones" class="btn btn-taller w-100 mb-2 btn-pers">Ver Historial de Trabajo</a>
                        
                        <a href="/reparaciones/crear" class="btn btn-outline-success w-100 btn-sm"> Registrar Nueva Orden</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
</body>
</html>