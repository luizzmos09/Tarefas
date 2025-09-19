<?php

use App\Http\Controllers\TarefaControler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/tarefa',  [TarefaControler::class, 'index']);
Route::get('/tarefa/find/{id}',  [TarefaControler::class, 'show']);
Route::post('/tarefa',  [TarefaControler::class, 'store']);
Route::put('/tarefa',  [TarefaControler::class, 'update']);
Route::delete('/tarefa/delete/{id}',  [TarefaControler::class, 'delete']);