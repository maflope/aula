<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Horario - Aula Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aula Inteligente</a>
            <div>
                <a href="/horarios" class="btn btn-light me-2">← Volver</a>
                <a href="/" class="btn btn-outline-light">Inicio</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h3 class="mb-0">⏰ Crear Nuevo Horario</h3>
            </div>
            <div class="card-body">
                <form>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Materia *</label>
                                <select class="form-select" required>
                                    <option>Matemáticas</option>
                                    <option>Física</option>
                                    <option>Química</option>
                                    <option>Programación</option>
                                    <option>Historia</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Docente *</label>
                                <select class="form-select" required>
                                    <option>Prof. García</option>
                                    <option>Prof. Martínez</option>
                                    <option>Prof. Rodríguez</option>
                                    <option>Prof. López</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Aula *</label>
                                <select class="form-select" required>
                                    <option>Aula 101</option>
                                    <option>Aula 102</option>
                                    <option>Laboratorio 1</option>
                                    <option>Auditorio</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Día de la semana *</label>
                                <select class="form-select" required>
                                    <option>Lunes</option>
                                    <option>Martes</option>
                                    <option>Miércoles</option>
                                    <option>Jueves</option>
                                    <option>Viernes</option>
                                    <option>Sábado</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hora de inicio *</label>
                                <input type="time" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hora de fin *</label>
                                <input type="time" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Grupo o sección</label>
                                <input type="text" class="form-control" placeholder="Ej: Grupo A, Sección 1">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Semestre</label>
                                <select class="form-select">
                                    <option>1er Semestre</option>
                                    <option>2do Semestre</option>
                                    <option>3er Semestre</option>
                                    <option>4to Semestre</option>
                                    <option>5to Semestre</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea class="form-control" rows="3" placeholder="Notas adicionales sobre el horario..."></textarea>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="recurring">
                        <label class="form-check-label" for="recurring">Horario recurrente (todas las semanas)</label>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-secondary me-md-2">Limpiar</button>
                        <button type="submit" class="btn btn-dark">Crear Horario</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>