<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Ruta PRINCIPAL - Dashboard
Route::get('/', function () {
    return view('dashboard');
});

// RUTAS para Aulas
Route::get('/aulas', function () {
    return view('aulas.index');
});
Route::get('/aulas/crear', function () {
    return view('aulas.create');
});

// RUTAS para Equipos  
Route::get('/equipos', function () {
    return view('equipos.index');
});
Route::get('/equipos/crear', function () {
    return view('equipos.create');
});

// RUTAS para Reservas
Route::get('/reservas', function () {
    return view('reservas.index');
});
Route::get('/reservas/crear', function () {
    return view('reservas.create');
});

// RUTAS para Docentes (¡SIN CONTROLADOR!)
Route::get('/docentes', function () {
    return view('docentes.index');
});
Route::get('/docentes/crear', function () {
    return view('docentes.create');
});
Route::get('/docentes/estadisticas', function () {
    return view('docentes.estadisticas');
});

// RUTAS para Materias
Route::get('/materias', function () {
    return view('materias.index');
});
Route::get('/materias/crear', function () {
    return view('materias.create');
});

// RUTAS para Aires Acondicionados
Route::get('/aires', function () {
    return view('aires.index');
});
Route::get('/aires/crear', function () {
    return view('aires.create');
});

// RUTAS para Muebles
Route::get('/muebles', function () {
    return view('muebles.index');
});
Route::get('/muebles/crear', function () {
    return view('muebles.create');
});

// RUTAS para Cortinas
Route::get('/cortinas', function () {
    return view('cortinas.index');
});
Route::get('/cortinas/crear', function () {
    return view('cortinas.create');
});

// RUTAS para Horarios
Route::get('/horarios', function () {
    return view('horarios.index');
});
Route::get('/horarios/crear', function () {
    return view('horarios.create');
});

// RUTAS para Disponibilidades
Route::get('/disponibilidades', function () {
    return view('disponibilidades.index');
});
Route::get('/disponibilidades/crear', function () {
    return view('disponibilidades.create');
});

// RUTAS para Focos
Route::get('/focos', function () {
    return view('focos.index');
});
Route::get('/focos/crear', function () {
    return view('focos.create');
});

// Ruta para procesar formularios SIN CONTROLADOR
Route::post('/docentes/guardar', function (Request $request) {
    // Aquí procesamos el formulario directamente
    return redirect('/docentes')->with('success', 'Docente guardado temporalmente');
});
Route::post('/sensores', [SensorController::class, 'store']);
// Ruta para GUARDAR focos
Route::post('/focos/guardar', function (Request $request) {
    $request->validate([
        'nombre' => 'required|string|max:255',
        'ubicacion_aula' => 'required|string|max:255',
        'tipo' => 'required|string|max:100',
        'potencia_w' => 'required|integer|min:1',
        'intensidad' => 'required|integer|min:0|max:100',
        'color_temperatura' => 'nullable|string',
        'sensor_movimiento' => 'sometimes|boolean',
        'control_voz' => 'sometimes|boolean',
        'estado' => 'required|string'
    ]);

    // Convertir checkboxes a boolean
    $data = $request->all();
    $data['sensor_movimiento'] = $request->has('sensor_movimiento');
    $data['control_voz'] = $request->has('control_voz');

    Foco::create($data);

    return redirect('/focos')->with('success', 'Foco registrado exitosamente!');
});

// Ruta para GUARDAR aires
Route::post('/aires/guardar', function (Request $request) {
    $request->validate([
        'nombre' => 'required|string|max:255',
        'ubicacion_aula' => 'required|string|max:255',
        'marca' => 'required|string|max:100',
        'modelo' => 'required|string|max:100',
        'capacidad_btu' => 'required|integer|min:1000',
        'temperatura_actual' => 'required|integer|min:16|max:30',
        'modo' => 'required|string',
        'velocidad_ventilador' => 'required|integer|min:1|max:4',
        'programable' => 'sometimes|boolean',
        'estado' => 'required|string'
    ]);

    // Convertir checkbox a boolean
    $data = $request->all();
    $data['programable'] = $request->has('programable');

    Aire::create($data);

    return redirect('/aires')->with('success', 'Aire acondicionado registrado exitosamente!');
});
Route::post('/aulas/guardar', function (Request $request) {
    // Validar los datos
    $request->validate([
        'nombre' => 'required|string|max:255',
        'ubicacion' => 'required|string|max:255',
        'capacidad' => 'required|integer|min:1',
        'equipamiento' => 'nullable|string',
        'estado' => 'required|string',
        'descripcion' => 'nullable|string'
    ]);

    // Guardar en la base de datos
    Aula::create([
        'nombre' => $request->nombre,
        'ubicacion' => $request->ubicacion,
        'capacidad' => $request->capacidad,
        'equipamiento' => $request->equipamiento,
        'estado' => $request->estado,
        'descripcion' => $request->descripcion
    ]);

    // Redirigir con mensaje de éxito
    return redirect('/aulas')->with('success', 'Aula creada exitosamente!');
});
// Ruta adicional de Pokémon
Route::get('/pokemon-chart', function () {
    return view('pokemon.chart');
});