<?php

use Illuminate\Support\Facades\Route;
use App\http\Controllers\CardController;
use App\http\Controllers\ColunaController;
use App\http\Controllers\FuncionarioController;
use App\http\Controllers\LoginController;
use App\http\Controllers\HomeController;
use App\Http\Middleware\LogadoWebMiddleware;
use App\Http\Middleware\SouAlunoMiddleware;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/cadastro_aviso', [CardController::class, 'card_cadastro_html'])->name('cadastro_aviso');
Route::get('/login_principal', [FuncionarioController::class, 'cadastro_html'])->name('login_principal');
Route::get('/login', [LoginController::class, 'mostrarlogin'])->name('login');
Route::get('/home', [HomeController::class, 'mostrarhome'])->name('home')->middleware(SouAlunoMiddleware::class);
Route::get('/coluna_cadastro', [ColunaController::class, 'coluna_cadastro'])->name('coluna_cadastro');
Route::get('/editar_card_html/{id}', [CardController::class, 'editar_card_html'])->name('editar_card');