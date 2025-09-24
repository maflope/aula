<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Mueble - Aula Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aula Inteligente</a>
            <div>
                <a href="/muebles" class="btn btn-light me-2">← Volver</a>
                <a href="/" class="btn btn-outline-light">Inicio</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0">🪑 Agregar Nuevo Mueble</h3>
            </div>
            <div class="card-body">
                <form>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tipo de mueble *</label>
                                <select class="form-select" required>
                                    <option>Silla estudiantil</option>
                                    <option>Mesa de trabajo</option>
                                    <option>Pupitre docente</option>
                                    <option>Armario</option>
                                    <option>Estantería</option>
                                    <option>Pizarra</option>
                                    <option>Escritorio</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Material *</label>
                                <select class="form-select" required>
                                    <option>Madera</option>
                                    <option>Metal</option>
                                    <option>Plástico</option>
                                    <option>Vidrio</option>
                                    <option>Mixto</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Color</label>
                                <input type="text" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Cantidad *</label>
                                <input type="number" class="form-control" min="1" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Aula asignada</label>
                                <select class="form-select">
                                    <option>Aula 101</option>
                                    <option>Aula 102</option>
                                    <option>Laboratorio 1</option>
                                    <option>Auditorio</option>
                                    <option>Sala de profesores</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Estado</label>
                                <select class="form-select">
                                    <option>Nuevo</option>
                                    <option>Buen estado</option>
                                    <option>Requiere mantenimiento</option>
                                    <option>Para reemplazar</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción adicional</label>
                        <textarea class="form-control" rows="3" placeholder="Detalles adicionales del mueble..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha de adquisición</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-secondary me-md-2">Limpiar</button>
                        <button type="submit" class="btn btn-success">Agregar Mueble</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>