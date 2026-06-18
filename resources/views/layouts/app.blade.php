<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taller MouseMotors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&family=Roboto:wght@400;500&display=swap" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
            margin: 0 !important;
            padding: 0 !important;
        }
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f6f9;
            overflow-x: hidden; 
        }
        h1, h2, h3, .navbar-brand {
            font-family: 'Montserrat', sans-serif;
        }
        .custom-navbar {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); 
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .navbar-brand:hover .bi-car-front-fill {
            transform: scale(1.1) rotate(-3deg);
            color: #ff4d4d !important;
        }
        .navbar-brand .bi-car-front-fill {
            transition: all 0.3s ease;
        }
        footer {
            background-color: #0f172a;
            border-top: 1px solid #1e293b;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 m-0 p-0">

    <nav class="navbar custom-navbar navbar-dark py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold fs-4" href="/">
                <i class="bi bi-car-front-fill me-2 text-danger" style="font-size: 1.8rem;"></i>
                <span class="text-uppercase tracking-wider">Mouse<span class="text-danger">Motors</span></span>
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white btn btn-outline-danger px-3 py-1 text-uppercase" href="/consultas">
                    <i class="bi bi-database-fill me-1"></i> Consultas SQL
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-0 my-5 flex-grow-1">
        <div class="px-4">
            @yield('contenido')
        </div>
    </div>

    <footer class="text-white text-center py-3 mt-auto">
        <div class="container-fluid"> 
            <p class="mb-1">&copy; 2026 Taller MouseMotors. Todos los derechos reservados.</p>
            <p class="text-secondary small mb-0">Desarrollado por el <span class="text-white">Grupo 11</span></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
