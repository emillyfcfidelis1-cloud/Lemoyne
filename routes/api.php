<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\ColunaController;
use App\Http\Controllers\CardController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/funcionario_cadastro', [FuncionarioController::class, 'funcionario_cadastro'])->name('funcionario_cadastro');
Route::get('/listar_funcionario', [FuncionarioController::class, 'listar_funcionario'])->name('listar_funcionario');
Route::put('/alterar_funcionario', [FuncionarioController::class, 'alterar_funcionario'])->name('alterar_funcionario');
Route::delete('/deletar_funcionario', [FuncionarioController::class, 'deletar_funcionario'])->name('deletar_funcionario');

Route::post('/coluna_cadastro', [ColunaController::class, 'coluna_cadastro'])->name('coluna_cadastro');
Route::get('/listar_coluna', [ColunaController::class, 'listar_coluna'])->name('listar_coluna');
Route::delete('/deletar_coluna', [ColunaController::class, 'deletar_coluna'])->name('deletar_coluna');
Route::put('/alterar_coluna', [ColunaController::class, 'alterar_coluna'])->name('alterar_coluna');

Route::get('/listar_card', [CardController::class, 'listar_card'])->name('listar_card');
Route::post('/card_cadastro', [CardController::class, 'card_cadastro'])->name('card_cadastro');
Route::put('/alterar_card', [CardController::class, 'alterar_card'])->name('alterar_card');
Route::delete('/deletar_card', [CardController::class, 'deletar_card'])->name('deletar_card');


