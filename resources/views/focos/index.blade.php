<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Focos - Aula Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-warning">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aula Inteligente</a>
            <a href="/" class="btn btn-light">← Volver al Inicio</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h3 class="mb-0">💡 Control de Iluminación</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Sistema de Iluminación</h5>
                        <p>Gestión inteligente de focos</p>
                        <div class="card">
                            <div class="card-body text-center">
                                <span style="font-size: 4rem;">💡</span>
                                <p class="mb-1"><strong>Estado Actual:</strong> 🔵 Encendido</p>
                                <p class="mb-1"><strong>Intensidad:</strong> 80%</p>
                                <p class="mb-0"><strong>Consumo:</strong> 150W</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6>Control de Focos</h6>
                                <div class="mb-3">
                                    <label class="form-label">Intensidad: 80%</label>
                                    <input type="range" class="form-range" min="0" max="100" value="80">
                                </div>
                                <div class="btn-group w-100 mb-3">
                                    <button class="btn btn-outline-warning">💡 Encender</button>
                                    <button class="btn btn-outline-warning">⚡ Media Luz</button>
                                    <button class="btn btn-outline-warning">🌙 Apagar</button>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="movementSensor" checked>
                                    <label class="form-check-label" for="movementSensor">Sensor de Movimiento</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="lightSensor" checked>
                                    <label class="form-check-label" for="lightSensor">Sensor de Luz Natural</label>
                                </div>
                                <button class="btn btn-warning w-100">💾 Guardar Configuración</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>