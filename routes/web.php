<?php

use App\Http\Controllers\Contactocontroller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\Nosotroscontroller;
use App\Http\Controllers\Productoscontroller;

Route::get('/', function () {
    return view('welcome');
});

route::get ('/inicio', [InicioController::class, 'index']);

route::get('/productos', [Productoscontroller::class, 'index']) ->name('productos');

route::get('/nosotros', [Nosotroscontroller::class, 'index']) ->name('nosotros');

route::get('/contacto', [Contactocontroller::class, 'index']) ->name('contacto');