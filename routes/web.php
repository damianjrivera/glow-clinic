<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\CitaController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


// =========================
// PANEL ADMIN
// =========================
Route::middleware(['auth','role:admin'])->group(function () {

    Route::get('/admin', [AdminController::class,'dashboard'])->name('admin.dashboard');

    Route::resource('pacientes', PacienteController::class);

    Route::resource('citas', CitaController::class);

});


// =========================
// PANEL PACIENTE
// =========================
Route::middleware(['auth','role:paciente'])->group(function () {

    Route::get('/paciente', function () {
        return view('paciente.dashboard');
    })->name('paciente.dashboard');

});


require __DIR__.'/auth.php';