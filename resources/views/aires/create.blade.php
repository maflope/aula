<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Aire Acondicionado - Aula Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-danger">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aula Inteligente</a>
            <div>
                <a href="/aires" class="btn btn-light me-2">← Volver</a>
                <a href="/" class="btn btn-outline-light">Inicio</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-danger text-white">
                <h3 class="mb-0">❄️ Registrar Nuevo Aire Acondicionado</h3>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="/aires/guardar" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nombre identificador *</label>
                                <input type="text" name="nombre" class="form-control" required placeholder="Ej: Aire Aula 101">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ubicación (Aula) *</label>
                                <select name="ubicacion_aula" class="form-select" required>
                                    <option value="">Seleccionar aula...</option>
                                    <option value="Aula 101">Aula 101</option>
                                    <option value="Aula 102">Aula 102</option>
                                    <option value="Laboratorio 1">Laboratorio 1</option>
                                    <option value="Laboratorio 2">Laboratorio 2</option>
                                    <option value="Auditorio">Auditorio</option>
                                    <option value="Sala de Conferencias">Sala de Conferencias</option>
                                    <option value="Biblioteca">Biblioteca</option>
                                    <option value="Oficina Administrativa">Oficina Administrativa</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Marca *</label>
                                <input type="text" name="marca" class="form-control" required placeholder="Ej: Samsung, LG, etc.">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Modelo *</label>
                                <input type="text" name="modelo" class="form-control" required placeholder="Ej: AR1234, AC5000, etc.">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Capacidad (BTU) *</label>
                                <select name="capacidad_btu" class="form-select" required>
                                    <option value="9000">9000 BTU (Aulas pequeñas)</option>
                                    <option value="12000">12000 BTU (Aulas medianas)</option>
                                    <option value="18000">18000 BTU (Aulas grandes)</option>
                                    <option value="24000">24000 BTU (Auditorios)</option>
                                    <option value="30000">30000 BTU (Espacios grandes)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Temperatura actual (°C) *</label>
                                <input type="number" name="temperatura_actual" class="form-control" min="16" max="30" value="22" required>
                                <small class="text-muted">Rango: 16°C - 30°C</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Modo de operación *</label>
                                <select name="modo" class="form-select" required>
                                    <option value="enfriamiento">Enfriamiento</option>
                                    <option value="calefaccion">Calefacción</option>
                                    <option value="ventilacion">Solo ventilador</option>
                                    <option value="auto">Automático</option>
                                    <option value="deshumidificador">Deshumidificador</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Velocidad del ventilador *</label>
                                <select name="velocidad_ventilador" class="form-select" required>
                                    <option value="1">Baja</option>
                                    <option value="2" selected>Media</option>
                                    <option value="3">Alta</option>
                                    <option value="4">Automática</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 form-check">
                                <input class="form-check-input" type="checkbox" name="programable" value="1" id="programable">
                                <label class="form-check-label" for="programable">Programable con timer</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Estado inicial *</label>
                                <select name="estado" class="form-select" required>
                                    <option value="encendido">Encendido</option>
                                    <option value="apagado" selected>Apagado</option>
                                    <option value="modo_ahorro">Modo ahorro de energía</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Configuración adicional (opcional)</label>
                        <textarea name="configuracion" class="form-control" rows="2" placeholder="Horarios programados, características especiales..."></textarea>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-secondary me-md-2">Limpiar</button>
                        <button type="submit" class="btn btn-danger">Registrar Aire Acondicionado</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>