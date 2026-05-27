<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotaController;

Route::redirect('/', '/notas');
Route::resource('notas', NotaController::class);