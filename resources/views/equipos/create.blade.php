<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Equipo - Aulas Inteligentes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aulas Inteligentes</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/">📊 Dashboard</a>
                <a class="nav-link" href="/aulas">🚪 Aulas</a>
                <a class="nav-link active" href="/equipos">💻 Equipos</a>
                <a class="nav-link" href="/reservas">📅 Reservas</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>➕ Agregar Nuevo Equipo</h1>
                    <a href="/equipos" class="btn btn-outline-secondary">↩️ Volver</a>
                </div>

                <div class="card shadow">
                    <div class="card-body">
                        <form>
                            <!-- Tipo de Equipo -->
                            <div class="mb-3">
                                <label for="tipo" class="form-label">🔧 Tipo de Equipo *</label>
                                <select class="form-control" id="tipo" required>
                                    <option value="">-- Seleccionar tipo --</option>
                                    <option value="proyector">📽️ Proyector</option>
                                    <option value="computadora">💻 Computadora</option>
                                    <option value="aire_acondicionado">❄️ Aire Acondicionado</option>
                                    <option value="pizarra_digital">📺 Pizarra Digital</option>
                                    <option value="impresora">🖨️ Impresora</option>
                                    <option value="router">📶 Router WiFi</option>
                                    <option value="otros">🔧 Otros</option>
                                </select>
                            </div>

                            <!-- Marca y Modelo -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="marca" class="form-label">🏷️ Marca *</label>
                                        <input type="text" class="form-control" id="marca" required 
                                               placeholder="Ej: Epson, Dell, LG">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="modelo" class="form-label">📋 Modelo *</label>
                                        <input type="text" class="form-control" id="modelo" required 
                                               placeholder="Ej: EB-X41, OptiPlex 3090">
                                    </div>
                                </div>
                            </div>

                            <!-- Número de Serie -->
                            <div class="mb-3">
                                <label for="serie" class="form-label">🔢 Número de Serie</label>
                                <input type="text" class="form-control" id="serie" 
                                       placeholder="Ej: SN123456789">
                            </div>

                            <!-- Aula Asignada -->
                            <div class="mb-3">
                                <label for="aula" class="form-label">🚪 Aula Asignada</label>
                                <select class="form-control" id="aula">
                                    <option value="">-- Sin asignar --</option>
                                    <option value="1">Aula 101</option>
                                    <option value="2">Aula 102</option>
                                    <option value="3">Aula 103</option>
                                    <option value="4">Laboratorio 1</option>
                                    <option value="5">Laboratorio 2</option>
                                </select>
                            </div>

                            <!-- Estado y Fecha de Mantenimiento -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="estado" class="form-label">🟢 Estado *</label>
                                        <select class="form-control" id="estado" required>
                                            <option value="operativo">✅ Operativo</option>
                                            <option value="mantenimiento">🔧 En mantenimiento</option>
                                            <option value="descompuesto">❌ Descompuesto</option>
                                            <option value="baja">🗑️ De baja</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="mantenimiento" class="form-label">📅 Próximo Mantenimiento</label>
                                        <input type="date" class="form-control" id="mantenimiento">
                                    </div>
                                </div>
                            </div>

                            <!-- Observaciones -->
                            <div class="mb-3">
                                <label for="observaciones" class="form-label">📝 Observaciones</label>
                                <textarea class="form-control" id="observaciones" rows="3" 
                                          placeholder="Detalles adicionales del equipo..."></textarea>
                            </div>

                            <!-- Botones -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-outline-danger me-md-2">🗑️ Limpiar</button>
                                <button type="submit" class="btn btn-success">💾 Guardar Equipo</button>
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