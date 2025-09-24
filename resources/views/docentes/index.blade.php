<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Docentes - Aula Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-warning">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aula Inteligente</a>
            <div>
                <a href="/" class="btn btn-light me-2">← Volver al Inicio</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h3 class="mb-0">👨‍🏫 Gestión de Docentes</h3>
            </div>
            <div class="card-body">
                <!-- Título y descripción -->
                <div class="text-center mb-4">
                    <h4 class="text-warning">Gestión de Docentes</h4>
                    <p class="lead">Gestión completa del personal docente</p>
                </div>

                <div class="row">
                    <!-- Columna de información -->
                    <div class="col-md-8">
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">📋 Información de Docentes</h5>
                            </div>
                            <div class="card-body">
                                <h6>Funcionalidades:</h6>
                                <ul class="mb-0">
                                    <li>Registro de nuevos docentes</li>
                                    <li>Asignación de materias</li>
                                    <li>Horarios disponibles</li>
                                    <li>Información de contacto</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Columna de acciones - SOLO UNA SECCIÓN -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">⚡ Acciones Rápidas</h5>
                            </div>
                            <div class="card-body text-center">
                                <a href="/docentes/crear" class="btn btn-warning w-100 mb-2">
                                    ➕ Nuevo Docente
                                </a>
                                <a href="/docentes" class="btn btn-outline-warning w-100 mb-2">
                                    📋 Listar Docentes
                                </a>
                                <a href="/docentes/estadisticas" class="btn btn-outline-dark w-100">
                                    📊 Estadísticas
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>