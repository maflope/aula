<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Reserva - Aulas Inteligentes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aulas Inteligentes</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/">📊 Dashboard</a>
                <a class="nav-link" href="/aulas">🚪 Aulas</a>
                <a class="nav-link" href="/equipos">💻 Equipos</a>
                <a class="nav-link active" href="/reservas">📅 Reservas</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>➕ Nueva Reserva</h1>
                    <a href="/reservas" class="btn btn-outline-secondary">↩️ Volver</a>
                </div>

                <div class="card shadow">
                    <div class="card-body">
                        <form>
                            <!-- Aula a Reservar -->
                            <div class="mb-3">
                                <label for="aula" class="form-label">🚪 Aula a Reservar *</label>
                                <select class="form-control" id="aula" required>
                                    <option value="">-- Seleccionar aula --</option>
                                    <option value="1">Aula 101 (Capacidad: 30) - 📽️💻</option>
                                    <option value="2">Aula 102 (Capacidad: 25) - ❄️📶</option>
                                    <option value="3">Aula 103 (Capacidad: 40) - 📺💻</option>
                                    <option value="4">Laboratorio 1 (Capacidad: 20) - 💻💻💻</option>
                                    <option value="5">Laboratorio 2 (Capacidad: 25) - 💻📶</option>
                                </select>
                            </div>

                            <!-- Fecha de Reserva -->
                            <div class="mb-3">
                                <label for="fecha" class="form-label">📅 Fecha de Reserva *</label>
                                <input type="date" class="form-control" id="fecha" required 
                                       min="<?= date('Y-m-d') ?>">
                            </div>

                            <!-- Horario -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="hora_inicio" class="form-label">⏰ Hora de Inicio *</label>
                                        <input type="time" class="form-control" id="hora_inicio" required 
                                               min="07:00" max="22:00">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="hora_fin" class="form-label">⏱️ Hora de Fin *</label>
                                        <input type="time" class="form-control" id="hora_fin" required 
                                               min="07:00" max="22:00">
                                    </div>
                                </div>
                            </div>

                            <!-- Información del Solicitante -->
                            <div class="mb-3">
                                <label for="solicitante" class="form-label">👤 Solicitante *</label>
                                <input type="text" class="form-control" id="solicitante" required 
                                       placeholder="Nombre completo del responsable">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">📧 Email de Contacto</label>
                                <input type="email" class="form-control" id="email" 
                                       placeholder="ejemplo@institucion.edu">
                            </div>

                            <div class="mb-3">
                                <label for="telefono" class="form-label">📞 Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" 
                                       placeholder="+54 11 1234-5678">
                            </div>

                            <!-- Detalles del Evento -->
                            <div class="mb-3">
                                <label for="evento" class="form-label">🎯 Nombre del Evento *</label>
                                <input type="text" class="form-control" id="evento" required 
                                       placeholder="Ej: Clase de Programación, Reunión de Departamento">
                            </div>

                            <div class="mb-3">
                                <label for="descripcion" class="form-label">📝 Descripción del Evento</label>
                                <textarea class="form-control" id="descripcion" rows="3" 
                                          placeholder="Detalles adicionales del evento, requisitos especiales..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="participantes" class="form-label">👥 Número de Participantes</label>
                                <input type="number" class="form-control" id="participantes" 
                                       min="1" max="100" placeholder="Ej: 25">
                            </div>

                            <!-- Requisitos Especiales -->
                            <div class="mb-3">
                                <label class="form-label">🎛️ Requisitos Especiales</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="requiere_proyector">
                                    <label class="form-check-label" for="requiere_proyector">📽️ Necesita proyector</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="requiere_computadoras">
                                    <label class="form-check-label" for="requiere_computadoras">💻 Necesita computadoras</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="requiere_sonido">
                                    <label class="form-check-label" for="requiere_sonido">🔊 Necesita sistema de sonido</label>
                                </div>
                            </div>

                            <!-- Botones -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-outline-danger me-md-2">🗑️ Limpiar</button>
                                <button type="submit" class="btn btn-success">✅ Crear Reserva</button>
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
