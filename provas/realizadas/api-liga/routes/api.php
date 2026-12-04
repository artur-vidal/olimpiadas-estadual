<?php

use App\Http\Controllers\ClassificacaoController;
use App\Http\Controllers\EquipeController;
use App\Http\Controllers\PartidaController;
use Illuminate\Support\Facades\Route;

Route::get('/equipes', [EquipeController::class, 'index']);

Route::get('/partidas', [PartidaController::class, 'index']);
Route::post('/partidas', [PartidaController::class, 'store']);

Route::get('/classificacao', ClassificacaoController::class);
