<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\EspecialidadeController;
use App\Http\Controllers\EnfermariaController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\EnfermeiroController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\TriagemController;
use App\Http\Controllers\InternacaoController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\ExameController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// CRUD Routes for Hospital Management
Route::resource('departamentos', DepartamentoController::class);
Route::resource('especialidades', EspecialidadeController::class);
Route::resource('enfermarias', EnfermariaController::class);
Route::resource('pacientes', PacienteController::class);
Route::resource('medicos', MedicoController::class);
Route::resource('enfermeiros', EnfermeiroController::class);
Route::resource('consultas', ConsultaController::class);
Route::resource('triagens', TriagemController::class);
Route::get('/api/pacientes/{cpf}/urgencia', [TriagemController::class, 'sugestaoUrgencia'])->name('api.pacientes.urgencia');
Route::get('internacoes/logs', [InternacaoController::class, 'logs'])->name('internacoes.logs');
Route::resource('internacoes', InternacaoController::class)->parameters(['internacoes' => 'internacao']);
Route::resource('medicamentos', MedicamentoController::class);
Route::resource('exames', ExameController::class);
