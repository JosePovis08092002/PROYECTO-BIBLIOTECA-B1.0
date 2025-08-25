<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumnoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Aquí registras todas las rutas web para tu aplicación.
| Estas rutas son cargadas por el RouteServiceProvider.
|
*/

// Ruta de inicio (welcome por defecto de Laravel)
Route::get('/', function () {
    return view('welcome');
});

// Ruta tipo resource para el CRUD de alumnos
Route::resource('alumnos', AlumnoController::class);
