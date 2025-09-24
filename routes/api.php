<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Foco;
use App\Models\Aire;

// API para la ESP32 - Control de dispositivos
Route::prefix('v1')->group(function () {
    
    // Obtener estado de todos los dispositivos de un aula
    Route::get('/aula/{nombre}/dispositivos', function ($nombreAula) {
        $focos = Foco::where('ubicacion', $nombreAula)->get();
        $aires = Aire::where('ubicacion', $nombreAula)->get();
        
        return response()->json([
            'aula' => $nombreAula,
            'focos' => $focos,
            'aires' => $aires,
            'timestamp' => now()
        ]);
    });

    // Obtener estado específico de un foco
    Route::get('/foco/{id}', function ($id) {
        $foco = Foco::findOrFail($id);
        return response()->json($foco);
    });

    // Actualizar estado de un foco (desde ESP32)
    Route::post('/foco/{id}/control', function (Request $request, $id) {
        $foco = Foco::findOrFail($id);
        
        $foco->update([
            'estado' => $request->estado,
            'intensidad' => $request->intensidad ?? $foco->intensidad
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Foco actualizado',
            'foco' => $foco
        ]);
    });

    // Obtener estado específico de un aire
    Route::get('/aire/{id}', function ($id) {
        $aire = Aire::findOrFail($id);
        return response()->json($aire);
    });

    // Actualizar estado de un aire (desde ESP32)
    Route::post('/aire/{id}/control', function (Request $request, $id) {
        $aire = Aire::findOrFail($id);
        
        $aire->update([
            'estado' => $request->estado,
            'temperatura' => $request->temperatura ?? $aire->temperatura,
            'modo' => $request->modo ?? $aire->modo
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Aire actualizado',
            'aire' => $aire
        ]);
    });

    // Registro de dispositivo ESP32
    Route::post('/dispositivo/registrar', function (Request $request) {
        $request->validate([
            'tipo' => 'required|in:foco,aire',
            'nombre' => 'required',
            'ubicacion' => 'required',
            'modelo' => 'required'
        ]);

        if ($request->tipo === 'foco') {
            $dispositivo = Foco::create([
                'nombre' => $request->nombre,
                'ubicacion' => $request->ubicacion,
                'tipo' => $request->modelo,
                'potencia' => $request->potencia ?? 0,
                'estado' => 'apagado'
            ]);
        } else {
            $dispositivo = Aire::create([
                'nombre' => $request->nombre,
                'ubicacion' => $request->ubicacion,
                'marca' => $request->marca ?? 'Desconocida',
                'modelo' => $request->modelo,
                'capacidad' => $request->capacidad ?? 0,
                'estado' => 'apagado'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Dispositivo registrado',
            'id' => $dispositivo->id,
            'dispositivo' => $dispositivo
        ]);
    });
});