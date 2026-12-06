<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\Productoscontroller;

Route::get('/', function () {
    return view('welcome');
});

route::get ('/inicio', [InicioController::class, 'index']);

route::get('/productos', [Productoscontroller::class, 'index']) ->name('productos');
