<?php

use Illuminate\Support\Facades\Route;
// Ejercicio 1: Rutas para estudiantes
Route::resource('students', App\Http\Controllers\StudentController::class);
Route::get('/', function () {
    return view('welcome');
});
