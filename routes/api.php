<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PacienteApiController;
use App\Http\Controllers\Api\ProdutoApiController;
use App\Http\Controllers\Api\AgendamentoApiController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('pacientes', PacienteApiController::class)
        ->names('api.pacientes');

    Route::get('/produtos', [ProdutoApiController::class, 'index']);
    Route::get('/produtos/{id}', [ProdutoApiController::class, 'show']);

    Route::get('/agendamentos', [AgendamentoApiController::class, 'index']);
    Route::get('/agendamentos/{id}', [AgendamentoApiController::class, 'show']);
    Route::post('/agendamentos', [AgendamentoApiController::class, 'store']);
});