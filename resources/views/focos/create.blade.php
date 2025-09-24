<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Foco - Aula Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-warning">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aula Inteligente</a>
            <div>
                <a href="/focos" class="btn btn-light me-2">← Volver</a>
                <a href="/" class="btn btn-outline-light">Inicio</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h3 class="mb-0">💡 Registrar Nuevo Foco Inteligente</h3>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="/focos/guardar" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nombre del foco *</label>
                                <input type="text" name="nombre" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ubicación (Aula) *</label>
                                <select name="ubicacion_aula" class="form-select" required>
                                    <option value="">Seleccionar aula...</option>
                                    <option value="Aula 101">Aula 101</option>
                                    <option value="Aula 102">Aula 102</option>
                                    <option value="Laboratorio 1">Laboratorio 1</option>
                                    <option value="Auditorio">Auditorio</option>
                                    <option value="Sala de Profesores">Sala de Profesores</option>
                                    <option value="Biblioteca">Biblioteca</option>
                                    <option value="Pasillo Principal">Pasillo Principal</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tipo de foco *</label>
                                <select name="tipo" class="form-select" required>
                                    <option value="LED">LED</option>
                                    <option value="Halógeno">Halógeno</option>
                                    <option value="Fluorescente">Fluorescente</option>
                                    <option value="Smart LED">Smart LED</option>
                                    <option value="Incandescente">Incandescente</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Potencia (Watts) *</label>
                                <input type="number" name="potencia_w" class="form-control" min="1" max="500" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Intensidad (%) *</label>
                                <input type="range" name="intensidad" class="form-range" min="0" max="100" value="100" required>
                                <output id="intensidadValue">100%</output>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Temperatura de color</label>
                                <select name="color_temperatura" class="form-select">
                                    <option value="">Seleccionar...</option>
                                    <option value="Cálido (2700K)">Cálido (2700K)</option>
                                    <option value="Neutro (4000K)">Neutro (4000K)</option>
                                    <option value="Frío (5000K)">Frío (5000K)</option>
                                    <option value="RGB Multicolor">RGB Multicolor</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Características inteligentes</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="sensor_movimiento" value="1" id="sensorMovimiento">
                                    <label class="form-check-label" for="sensorMovimiento">Sensor de movimiento</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="control_voz" value="1" id="controlVoz">
                                    <label class="form-check-label" for="controlVoz">Control por voz</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Estado inicial *</label>
                                <select name="estado" class="form-select" required>
                                    <option value="encendido">Encendido</option>
                                    <option value="apagado" selected>Apagado</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Configuración adicional (opcional)</label>
                        <textarea name="configuracion" class="form-control" rows="2" placeholder="Notas o configuración especial..."></textarea>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-secondary me-md-2">Limpiar</button>
                        <button type="submit" class="btn btn-warning">Registrar Foco</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Mostrar valor de intensidad en tiempo real
        const intensidadSlider = document.querySelector('input[name="intensidad"]');
        const intensidadOutput = document.getElementById('intensidadValue');
        
        intensidadSlider.addEventListener('input', function() {
            intensidadOutput.textContent = this.value + '%';
        });
    </script>
</body>
</html>