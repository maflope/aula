<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipos - Aulas Inteligentes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Aulas Inteligentes</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/">Dashboard</a>
                <a class="nav-link" href="/aulas">Aulas</a>
                <a class="nav-link active" href="/equipos">Equipos</a>
                <a class="nav-link" href="/reservas">Reservas</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Lista de Equipos</h1>
        <a href="/equipos/crear" class="btn btn-primary mb-3">Crear Nuevo Equipo</a>
        
        <div class="card">
            <div class="card-body">
                <p>Aquí irá la tabla con todos los equipos del sistema</p>
                <p class="text-muted">Funcionalidad de listar equipos</p>
            </div>
        </div>
    </div>
</body>
</html>