<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TabelaController;
use App\Http\Controllers\AddController;
use App\Http\Controllers\UDController;
use App\Http\Controllers\LRController;
use App\Http\Controllers\UtilizadorController;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\EmprestimoController;

Route::get('/', [LivroController::class, 'dashboard'])->name('dashboard');

Route::get('/crud', fn () => view('pages.crud'));
Route::get('/login', fn () => view('pages.login'));
Route::post('/login', [LRController::class, 'login'])->name('login');
Route::post('/logout', [LRController::class, 'logout'])->name('logout');


Route::get('/registro', fn () => view('pages.registro'));
Route::post('/registro', [LRController::class, 'store'])->name('registro.store');

Route::get('/ajax/tabela/{id}', [TabelaController::class, 'tabela']);
Route::get('/ajax/inputs/{id}', [TabelaController::class, 'inputs']);

Route::get('/tabela/{id}/create', [AddController::class, 'create'])->name('tabela.create');
Route::post('/tabela/{id}/salvar', [AddController::class, 'store'])->name('tabela.salvar');

Route::put('/tabela/ud/{id}', [UDController::class, 'update'])->name('tabela.update');
Route::delete('/tabela/ud/{id}', [UDController::class, 'destroy'])->name('tabela.destroy');

Route::put('/tabela/utilizador/{id}', [UtilizadorController::class, 'update'])->name('utilizadores.update');
Route::delete('/tabela/utilizador/{id}', [UtilizadorController::class, 'destroy'])->name('utilizadores.destroy');

Route::put('/tabela/emprestimo/{id}', [EmprestimoController::class, 'update'])->name('emprestimos.update');
Route::delete('/tabela/emprestimo/{id}', [EmprestimoController::class, 'destroy'])->name('emprestimos.destroy');
