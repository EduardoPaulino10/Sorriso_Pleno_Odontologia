
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\AgendamentoController;

Route::get('/', function () {
    return redirect()->route('pacientes.index');
});

Route::resource('pacientes', PacienteController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);


Route::resource('produtos', ProdutoController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::resource('agendamentos', AgendamentoController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);