<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Docente - Aula Inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-warning">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aula Inteligente</a>
            <div>
                <a href="/docentes" class="btn btn-light me-2">← Volver</a>
                <a href="/" class="btn btn-outline-light">Inicio</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h3 class="mb-0">👨‍🏫 Registrar Nuevo Docente</h3>
            </div>
            <div class="card-body">
                <!-- Mostrar mensajes de éxito/error -->
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

               
                <form action="/docentes/guardar" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nombre completo *</label>
                                <input type="text" name="nombre_completo" class="form-control" value="{{ old('nombre_completo') }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Especialidad *</label>
                                <input type="text" name="especialidad" class="form-control" value="{{ old('especialidad') }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Teléfono</label>
                                <input type="tel" name="telefono" class="form-control" value="{{ old('telefono') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Materias que imparte</label>
                                <select name="materias[]" class="form-select" multiple>
                                    <option value="Matemáticas" {{ in_array('Matemáticas', old('materias', [])) ? 'selected' : '' }}>Matemáticas</option>
                                    <option value="Física" {{ in_array('Física', old('materias', [])) ? 'selected' : '' }}>Física</option>
                                    <option value="Química" {{ in_array('Química', old('materias', [])) ? 'selected' : '' }}>Química</option>
                                    <option value="Programación" {{ in_array('Programación', old('materias', [])) ? 'selected' : '' }}>Programación</option>
                                    <option value="Historia" {{ in_array('Historia', old('materias', [])) ? 'selected' : '' }}>Historia</option>
                                    <option value="Literatura" {{ in_array('Literatura', old('materias', [])) ? 'selected' : '' }}>Literatura</option>
                                </select>
                                <small class="text-muted">Mantén presionado Ctrl para seleccionar múltiples materias</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Estado *</label>
                                <select name="estado" class="form-select" required>
                                    <option value="activo" {{ old('estado') == 'activo' ? 'selected' : '' }}>Activo</option>
                                    <option value="inactivo" {{ old('estado') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                                    <option value="vacaciones" {{ old('estado') == 'vacaciones' ? 'selected' : '' }}>Vacaciones</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea name="observaciones" class="form-control" rows="3">{{ old('observaciones') }}</textarea>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-secondary me-md-2">Limpiar</button>
                        <button type="submit" class="btn btn-warning">Guardar Docente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>