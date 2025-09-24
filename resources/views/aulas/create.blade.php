<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Aula - Aulas Inteligentes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aulas Inteligentes</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/">📊 Dashboard</a>
                <a class="nav-link active" href="/aulas">🚪 Aulas</a>
                <a class="nav-link" href="/equipos">💻 Equipos</a>
                <a class="nav-link" href="/reservas">📅 Reservas</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>➕ Crear Nueva Aula</h1>
                    <a href="/aulas" class="btn btn-outline-secondary">↩️ Volver</a>
                </div>

                <div class="card shadow">
                    <div class="card-body">
                        <form>
                            <!-- Nombre del Aula -->
                            <div class="mb-3">
                                <label for="nombre" class="form-label">🏷️ Nombre del Aula *</label>
                                <input type="text" class="form-control" id="nombre" required 
                                       placeholder="Ej: Aula 101 - Laboratorio de Computación">
                            </div>

                            <!-- Ubicación -->
                            <div class="mb-3">
                                <label for="ubicacion" class="form-label">📍 Ubicación *</label>
                                <input type="text" class="form-control" id="ubicacion" required 
                                       placeholder="Ej: Primer piso, Ala norte">
                            </div>

                            <!-- Capacidad y Estado -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="capacidad" class="form-label">👥 Capacidad *</label>
                                        <input type="number" class="form-control" id="capacidad" required 
                                               min="1" max="100" placeholder="Ej: 30">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="estado" class="form-label">🟢 Estado</label>
                                        <select class="form-control" id="estado">
                                            <option value="disponible">✅ Disponible</option>
                                            <option value="mantenimiento">🔧 En mantenimiento</option>
                                            <option value="ocupada">🚫 Ocupada</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Características -->
                            <div class="mb-3">
                                <label class="form-label">🎯 Características</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="proyector">
                                    <label class="form-check-label" for="proyector">📽️ Proyector</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="aire_acondicionado">
                                    <label class="form-check-label" for="aire_acondicionado">❄️ Aire Acondicionado</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="computadoras">
                                    <label class="form-check-label" for="computadoras">💻 Computadoras</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="wifi">
                                    <label class="form-check-label" for="wifi">📶 WiFi</label>
                                </div>
                            </div>

                            <!-- Descripción -->
                            <div class="mb-3">
                                <label for="descripcion" class="form-label">📝 Descripción</label>
                                <textarea class="form-control" id="descripcion" rows="3" 
                                          placeholder="Características adicionales del aula..."></textarea>
                            </div>

                            <!-- Botones -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-outline-danger me-md-2">🗑️ Limpiar</button>
                                <button type="submit" class="btn btn-success">💾 Guardar Aula</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-5 py-3 bg-light">
        <div class="container text-center">
            <p class="mb-0">© 2024 Aulas Inteligentes - Sistema de Gestión</p>
        </div>
    </footer>
</body>
</html>