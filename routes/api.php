<?php

    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\Api\AuthController;

    // Rutas públicas (no requieren autenticación)
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Rutas protegidas (requieren un token de Sanctum válido)
    // El middleware 'auth:sanctum' se encarga de esto.
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        Route::post('/logout', [AuthController::class, 'logout']);

        // Puedes añadir más rutas protegidas aquí
        Route::get('/items', function() {
            return response()->json(['item1', 'item2', 'item3']);
        });
    });



