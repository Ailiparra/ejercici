<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TipCalculatorController;
use App\Http\Controllers\PasswordGeneratorController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\MemoryGameController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\TimerController;

Route::get('/', function () {
    return view('welcome');
});

//Rutas de el ejercicio de tareas
Route::get('/tareas', [TaskController::class, 'index']);
Route::post('/tareas', [TaskController::class, 'store']);
Route::put('/tareas/{task}', [TaskController::class, 'update']);
Route::delete('/tareas/{task}', [TaskController::class, 'destroy']);

//Rutas de la calculadora de propinas
Route::get('/propinas', [TipCalculatorController::class, 'index']);
Route::post('/propinas', [TipCalculatorController::class, 'calculate']);


//Rutas del generador de contraseñas
Route::get('/contrasenas', [PasswordGeneratorController::class, 'index']);
Route::post('/contrasenas', [PasswordGeneratorController::class, 'generate']);

//Rutas del gestor de gastos
Route::get('/gastos', [ExpenseController::class, 'index']);
Route::post('/gastos', [ExpenseController::class, 'store']);
Route::put('/gastos/{expense}', [ExpenseController::class, 'update']);
Route::delete('/gastos/{expense}', [ExpenseController::class, 'destroy']);

//Rutas del sistema de reservas
Route::get('/reservas', [ReservationController::class, 'index']);
Route::get('/reservas/crear', [ReservationController::class, 'create']);
Route::post('/reservas', [ReservationController::class, 'store']);
Route::put('/reservas/{reservation}', [ReservationController::class, 'update']);
Route::delete('/reservas/{reservation}', [ReservationController::class, 'destroy']);

//Rutas del sistema de notas
Route::get('/notas', [NoteController::class, 'index']);
Route::get('/notas/crear', [NoteController::class, 'create']);
Route::post('/notas', [NoteController::class, 'store']);
Route::get('/notas/{note}/editar', [NoteController::class, 'edit']);
Route::put('/notas/{note}', [NoteController::class, 'update']);
Route::delete('/notas/{note}', [NoteController::class, 'destroy']);

//
Route::get('/eventos', [EventController::class, 'index']);
Route::get('/eventos/crear', [EventController::class, 'create']);
Route::post('/eventos', [EventController::class, 'store']);
Route::get('/eventos/{event}/editar', [EventController::class, 'edit']);
Route::put('/eventos/{event}', [EventController::class, 'update']);
Route::delete('/eventos/{event}', [EventController::class, 'destroy']);

//Rutas de Plataforma de recetas
Route::get('/recetas', [RecipeController::class, 'index']);
Route::get('/recetas/crear', [RecipeController::class, 'create']);
Route::post('/recetas', [RecipeController::class, 'store']);
Route::get('/recetas/{recipe}', [RecipeController::class, 'show']);
Route::get('/recetas/{recipe}/editar', [RecipeController::class, 'edit']);
Route::put('/recetas/{recipe}', [RecipeController::class, 'update']);
Route::delete('/recetas/{recipe}', [RecipeController::class, 'destroy']);

//Rutas del juego de memoria
Route::get('/juego-memoria', [MemoryGameController::class, 'index']);

//Rutas del sistema de encuestas
Route::get('/encuestas', [SurveyController::class, 'index']);
Route::get('/encuestas/crear', [SurveyController::class, 'create']);
Route::post('/encuestas', [SurveyController::class, 'store']);
Route::get('/encuestas/{survey}', [SurveyController::class, 'show']);
Route::delete('/encuestas/{survey}', [SurveyController::class, 'destroy']);

//Rutas del cronometro online
Route::get('/cronometro', [TimerController::class, 'index']);
