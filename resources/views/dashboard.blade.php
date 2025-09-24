<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .module-card {
            height: 100%;
            border: none;
            border-radius: 15px;
        }
        .btn-module {
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 500;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary shadow">
        <div class="container">
            <span class="navbar-brand mb-0 h1">🏫 Aula Inteligente</span>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="text-center mb-4">
            <h1 class="text-primary">Bienvenido al Aula Virtual</h1>
            <p class="lead text-muted">Selecciona una opción para comenzar:</p>
        </div>

        <div class="row g-4">
            <!-- Fila 1 -->
            <div class="col-md-4">
                <div class="card module-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <h5 class="card-title text-primary">🏢 Aulas</h5>
                        <p class="card-text text-muted">Gestiona las aulas disponibles</p>
                        <a href="/aulas" class="btn btn-primary btn-module">Acceder</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card module-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <h5 class="card-title text-success">📅 Reservas</h5>
                        <p class="card-text text-muted">Administra reservas de aulas</p>
                        <a href="/reservas" class="btn btn-success btn-module">Acceder</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card module-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <h5 class="card-title text-warning">👨‍🏫 Docentes</h5>
                        <p class="card-text text-muted">Gestiona información docente</p>
                        <a href="/docentes" class="btn btn-warning btn-module">Acceder</a>
                    </div>
                </div>
            </div>

            <!-- Fila 2 -->
            <div class="col-md-4">
                <div class="card module-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <h5 class="card-title text-info">📚 Materias</h5>
                        <p class="card-text text-muted">Administra materias académicas</p>
                        <a href="/materias" class="btn btn-info btn-module">Acceder</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card module-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <h5 class="card-title text-secondary">🔄 Disponibilidades</h5>
                        <p class="card-text text-muted">Consulta disponibilidades</p>
                        <a href="/disponibilidades" class="btn btn-secondary btn-module">Acceder</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card module-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <h5 class="card-title text-dark">⏰ Horarios</h5>
                        <p class="card-text text-muted">Gestiona horarios de clases</p>
                        <a href="/horarios" class="btn btn-dark btn-module">Acceder</a>
                    </div>
                </div>
            </div>

            <!-- Fila 3 - Control Ambiental -->
            <div class="col-md-4">
                <div class="card module-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <h5 class="card-title text-danger">❄️ Aires Acondicionados</h5>
                        <p class="card-text text-muted">Control de temperatura</p>
                        <a href="/aires" class="btn btn-danger btn-module">Acceder</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card module-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <h5 class="card-title text-warning">💡 Focos</h5>
                        <p class="card-text text-muted">Control de iluminación</p>
                        <a href="/focos" class="btn btn-warning btn-module">Acceder</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card module-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <h5 class="card-title text-info">🪟 Cortinas</h5>
                        <p class="card-text text-muted">Control de cortinas</p>
                        <a href="/cortinas" class="btn btn-info btn-module">Acceder</a>
                    </div>
                </div>
            </div>

            <!-- Fila 4 -->
            <div class="col-md-4 mx-auto">
                <div class="card module-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <h5 class="card-title text-success">🪑 Muebles</h5>
                        <p class="card-text text-muted">Gestiona mobiliario</p>
                        <a href="/muebles" class="btn btn-success btn-module">Acceder</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>