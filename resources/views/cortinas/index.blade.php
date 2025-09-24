<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cortinas - Aula Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-info">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aula Inteligente</a>
            <a href="/" class="btn btn-light">← Volver al Inicio</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h3 class="mb-0">🪟 Control de Cortinas</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Control de Iluminación Natural</h5>
                        <p>Gestión automática de cortinas</p>
                        <div class="card">
                            <div class="card-body text-center">
                                <span style="font-size: 4rem;">🪟</span>
                                <p class="mb-1"><strong>Estado Actual:</strong> 🔵 Cerradas</p>
                                <p class="mb-0"><strong>Nivel de Luz:</strong> 75%</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6>Control Manual</h6>
                                <div class="mb-3">
                                    <label class="form-label">Apertura: 0%</label>
                                    <input type="range" class="form-range" min="0" max="100" value="0">
                                </div>
                                <div class="btn-group w-100 mb-3">
                                    <button class="btn btn-outline-info">🔼 Abrir</button>
                                    <button class="btn btn-outline-info">⏸️ Pausar</button>
                                    <button class="btn btn-outline-info">🔽 Cerrar</button>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="autoMode">
                                    <label class="form-check-label" for="autoMode">Modo Automático</label>
                                </div>
                                <button class="btn btn-info w-100">Aplicar Configuración</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>