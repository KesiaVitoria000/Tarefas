<?php

use App\Http\Controllers\tarefaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/tarefa', [tarefaController::class, 'index']);
Route::get('/tarefa/find/{id}', [tarefaController::class, 'show']);
Route::post('/tarefa', [tarefaController::class, 'store']);
Route::put('/tarefa', [tarefaController::class, 'update']);
Route::delete('/tarefa/delete/{id}', [tarefaController::class, 'delete']);