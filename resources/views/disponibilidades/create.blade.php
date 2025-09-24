<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Disponibilidad - Aula Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-secondary">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aula Inteligente</a>
            <div>
                <a href="/disponibilidades" class="btn btn-light me-2">← Volver</a>
                <a href="/" class="btn btn-outline-light">Inicio</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                <h3 class="mb-0">🔄 Crear Nueva Disponibilidad</h3>
            </div>
            <div class="card-body">
                <form>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Recurso *</label>
                                <select class="form-select" required>
                                    <option>Aula</option>
                                    <option>Docente</option>
                                    <option>Equipo</option>
                                    <option>Mobiliario</option>
                                    <option>Laboratorio</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Elemento específico *</label>
                                <select class="form-select" required>
                                    <option>Aula 101</option>
                                    <option>Aula 102</option>
                                    <option>Prof. García</option>
                                    <option>Proyector 1</option>
                                    <option>Computadoras Lab</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tipo de disponibilidad *</label>
                                <select class="form-select" required>
                                    <option>Disponible</option>
                                    <option>Ocupado</option>
                                    <option>Mantenimiento</option>
                                    <option>Reservado</option>
                                    <option>Fuera de servicio</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Fecha *</label>
                                <input type="date" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hora de inicio</label>
                                <input type="time" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hora de fin</label>
                                <input type="time" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Motivo o descripción</label>
                        <textarea class="form-control" rows="3" placeholder="Razón de la disponibilidad..."></textarea>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="recurring">
                        <label class="form-check-label" for="recurring">Disponibilidad recurrente</label>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Prioridad</label>
                        <select class="form-select">
                            <option>Alta</option>
                            <option>Media</option>
                            <option>Baja</option>
                        </select>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-light me-md-2">Limpiar</button>
                        <button type="submit" class="btn btn-secondary">Guardar Disponibilidad</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>