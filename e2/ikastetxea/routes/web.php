<?php

use App\Http\Controllers\GroupController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

/* Route::get('/', function () {
    return view('welcome');
}); */

Route::get('/', function () {
    return view('home');
})->name('home');

// Se pone historioa.historioa por que pertenece a una subcarpeta
Route::get('/historioa', function () {
    return view('historioa.historioa');
})->name('historioa');

Route::get('/kokapena', function () {
    return view('kokapena.kokapena');
})->name('kokapena');

Route::get('/ordutegia-eta-kontaktua', function () {
    return view('ordutegia-eta-kontaktua.ordutegia-eta-kontaktua');
})->name('ordutegia-eta-kontaktua');

/* Route::get('/ikasleak', function () {
    return view('ikasleak.ikasleak');
})->name('ikasleak'); */

// Rutas para los grupos (Taldeak): listado general y detalle de un grupo concreto
Route::get('/taldeak', [GroupController::class, 'index'])->name('group.index');
Route::get('/taldeak/{id}', [GroupController::class, 'show'])->name('group.show');

// Rutas para los alumnos (Ikasleak): listado con filtro opcional y ficha individual
Route::get('/ikasleak', [StudentController::class, 'index'])->name('student.index');
Route::get('/ikasleak/{id}', [StudentController::class, 'show'])->name('student.show');
