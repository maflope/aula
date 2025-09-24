<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Materia - Aula Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-info">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aula Inteligente</a>
            <div>
                <a href="/materias" class="btn btn-light me-2">← Volver</a>
                <a href="/" class="btn btn-outline-light">Inicio</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h3 class="mb-0">📚 Crear Nueva Materia</h3>
            </div>
            <div class="card-body">
                <form>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nombre de la materia *</label>
                                <input type="text" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Código *</label>
                                <input type="text" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Créditos *</label>
                                <input type="number" class="form-control" min="1" max="10" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Área de conocimiento</label>
                                <select class="form-select">
                                    <option>Ciencias Exactas</option>
                                    <option>Ciencias Sociales</option>
                                    <option>Humanidades</option>
                                    <option>Tecnología</option>
                                    <option>Artes</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Horas semanales *</label>
                                <input type="number" class="form-control" min="1" max="20" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Estado</label>
                                <select class="form-select">
                                    <option>Activa</option>
                                    <option>Inactiva</option>
                                    <option>En revisión</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" rows="3" placeholder="Descripción de la materia..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Prerrequisitos</label>
                        <select class="form-select" multiple>
                            <option>Matemáticas Básicas</option>
                            <option>Programación I</option>
                            <option>Física General</option>
                        </select>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-secondary me-md-2">Limpiar</button>
                        <button type="submit" class="btn btn-info">Crear Materia</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>