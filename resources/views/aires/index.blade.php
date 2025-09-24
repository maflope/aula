<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aires Acondicionados - Aula Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-danger">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aula Inteligente</a>
            <a href="/" class="btn btn-light">← Volver al Inicio</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-danger text-white">
                <h3 class="mb-0">❄️ Control de Aires Acondicionados</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Control de Clima</h5>
                        <p>Gestión inteligente de temperatura</p>
                        <div class="card">
                            <div class="card-body">
                                <h6>Estado Actual:</h6>
                                <div class="text-center">
                                    <span style="font-size: 3rem;">❄️</span>
                                    <p class="mb-1"><strong>Temperatura:</strong> 22°C</p>
                                    <p class="mb-1"><strong>Modo:</strong> Enfriamiento</p>
                                    <p class="mb-0"><strong>Estado:</strong> ✅ Activo</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6>Controles</h6>
                                <div class="mb-3">
                                    <label class="form-label">Temperatura: 22°C</label>
                                    <input type="range" class="form-range" min="16" max="30" value="22">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Modo:</label>
                                    <select class="form-select">
                                        <option>Enfriamiento</option>
                                        <option>Calefacción</option>
                                        <option>Ventilación</option>
                                        <option>Automático</option>
                                    </select>
                                </div>
                                <button class="btn btn-danger w-100">Aplicar Configuración</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>