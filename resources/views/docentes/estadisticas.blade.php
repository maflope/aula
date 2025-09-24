<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadísticas Docentes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-warning">
        <div class="container">
            <a class="navbar-brand" href="/">🏫 Aula Inteligente</a>
            <a href="/docentes" class="btn btn-light">← Volver a Docentes</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h3 class="mb-0">📊 Estadísticas de Docentes</h3>
            </div>
            <div class="card-body">
                <h4>Resumen General</h4>
                <p>Aquí van las estadísticas de los docentes...</p>
                
                <div class="alert alert-info">
                    <strong>Próximamente:</strong> Gráficos y estadísticas avanzadas
                </div>
                
                <a href="/docentes" class="btn btn-warning">Volver a Docentes</a>
            </div>
        </div>
    </div>
</body>
</html>
<!-- ... código anterior ... -->
<div class="card-body">
    <h4>Estadísticas Reales</h4>
    
    <div class="row">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total Docentes</h5>
                    <h2 class="text-warning">{{ $totalDocentes }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Docentes Activos</h5>
                    <h2 class="text-success">{{ $docentesActivos }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Inactivos/Vacaciones</h5>
                    <h2 class="text-danger">{{ $totalDocentes - $docentesActivos }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h5>Distribución por Especialidad</h5>
        </div>
        <div class="card-body">
            @foreach($porEspecialidad as $especialidad)
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span>{{ $especialidad->especialidad }}</span>
                <span class="badge bg-warning">{{ $especialidad->total }} docentes</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
<!-- ... código posterior ... -->