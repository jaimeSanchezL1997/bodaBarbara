<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvitadoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/invitados/buscar', [InvitadoController::class, 'ajax'])->name('invitados.buscar');

// Endpoint que guarda un invitado (POST)
Route::post('/invitados/guardar', [InvitadoController::class, 'guardar'])->name('invitados.guardar');

Route::post('/invitados/confirmar', [InvitadoController::class, 'confirmar'])->name('invitados.confirmar');

Route::get('/invitados/boleto/{id}', [InvitadoController::class, 'boleto'])->name('invitados.boleto');


Route::get('/invitados/boletos', [InvitadoController::class, 'boletos'])->name('invitados.boletos');
