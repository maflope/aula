<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Cortina - Aula Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-info">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aula Inteligente</a>
            <div>
                <a href="/cortinas" class="btn btn-light me-2">← Volver</a>
                <a href="/" class="btn btn-outline-light">Inicio</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h3 class="mb-0">🪑 Registrar Nueva Cortina Inteligente</h3>
            </div>
            <div class="card-body">
                <form>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tipo de cortina *</label>
                                <select class="form-select" required>
                                    <option>Vertical</option>
                                    <option>Horizontal</option>
                                    <option>Persiana</option>
                                    <option>Blackout</option>
                                    <option>Sheer</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Material *</label>
                                <select class="form-select" required>
                                    <option>Tela</option>
                                    <option>Madera</option>
                                    <option>Aluminio</option>
                                    <option>PVC</option>
                                    <option>Bambú</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Color</label>
                                <input type="color" class="form-control form-control-color">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Dimensiones (metros) *</label>
                                <div class="row">
                                    <div class="col">
                                        <input type="number" class="form-control" placeholder="Ancho" step="0.01" required>
                                    </div>
                                    <div class="col">
                                        <input type="number" class="form-control" placeholder="Alto" step="0.01" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Aula asignada *</label>
                                <select class="form-select" required>
                                    <option>Aula 101</option>
                                    <option>Aula 102</option>
                                    <option>Laboratorio 1</option>
                                    <option>Auditorio</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tipo de control</label>
                                <select class="form-select">
                                    <option>Motorizado</option>
                                    <option>Manual</option>
                                    <option>Híbrido</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Sensor de luz incorporado</label>
                                <select class="form-select">
                                    <option>Sí</option>
                                    <option>No</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Control por voz</label>
                                <select class="form-select">
                                    <option>Disponible</option>
                                    <option>No disponible</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Características especiales</label>
                        <textarea class="form-control" rows="3" placeholder="Funciones inteligentes adicionales..."></textarea>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-secondary me-md-2">Limpiar</button>
                        <button type="submit" class="btn btn-info">Registrar Cortina</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>