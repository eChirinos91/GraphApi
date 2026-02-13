<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NodeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí se registran las rutas API para la aplicación. Estas rutas
| son cargadas por el RouteServiceProvider y están asignadas al
| grupo de middleware "api".
|
*/

// Rutas para gestionar nodos
Route::prefix('nodes')->group(function () {
    // GET /api/nodes - Listar todos los nodos raíz
    Route::get('/', [NodeController::class, 'index']);

    // POST /api/nodes - Crear un nuevo nodo
    Route::post('/', [NodeController::class, 'store']);

    // GET /api/nodes/{id} - Obtener un nodo por ID
    Route::get('/{id}', [NodeController::class, 'show']);

    // GET /api/nodes/{id}/children - Listar hijos de un nodo
    Route::get('/{id}/children', [NodeController::class, 'children']);

    // DELETE /api/nodes/{id} - Eliminar un nodo
    Route::delete('/{id}', [NodeController::class, 'destroy']);
});
