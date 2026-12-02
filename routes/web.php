<?php

use App\Http\Controllers\ChamadoController;
use Illuminate\Support\Facades\Route;

// Redirecionamento da raiz para a listagem de chamados
Route::get('/', function () {
    return redirect('/chamados');
});

Route:: resource('chamados', ChamadoController::class);

