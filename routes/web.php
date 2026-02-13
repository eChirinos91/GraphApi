<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/download/postman-collection', function () {
    $filePath = base_path('GraphAPI_Postman_Collection.json');

    if (!file_exists($filePath)) {
        abort(404, 'Archivo de colección Postman no encontrado');
    }

    return response()->download($filePath, 'GraphAPI_Postman_Collection.json', [
        'Content-Type' => 'application/json',
    ]);
})->name('download.postman');
