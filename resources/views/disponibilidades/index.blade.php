<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disponibilidades - Aula Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-secondary">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aula Inteligente</a>
            <a href="/" class="btn btn-light">← Volver al Inicio</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                <h3 class="mb-0">🔄 Consulta de Disponibilidades</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Estado de Recursos</h5>
                        <p>Consulta en tiempo real</p>
                        <div class="card">
                            <div class="card-body">
                                <h6>Disponibilidad Actual:</h6>
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        🏢 Aulas
                                        <span class="badge bg-success rounded-pill">12 disponibles</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        👨‍🏫 Docentes
                                        <span class="badge bg-warning rounded-pill">8 disponibles</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        💡 Equipos
                                        <span class="badge bg-danger rounded-pill">3 en mantenimiento</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6>Filtros de Búsqueda</h6>
                                <div class="mb-3">
                                    <label class="form-label">Recurso:</label>
                                    <select class="form-select">
                                        <option>Todos los recursos</option>
                                        <option>Aulas</option>
                                        <option>Docentes</option>
                                        <option>Equipos</option>
                                        <option>Mobiliario</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Fecha:</label>
                                    <input type="date" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Horario:</label>
                                    <input type="time" class="form-control">
                                </div>
                                <button class="btn btn-secondary w-100">🔍 Buscar Disponibilidad</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>