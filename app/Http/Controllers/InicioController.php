<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function index()
    {
        $nombreProyecto= 'Sweety Bites';
        
        $descripción= 'Bienvenido a nuestra maravillosa aplicación';

        $modulos= [
         'categorias',
         'productos',
         'usuarios',
        ];

        return view('inicio', [ 
            'nombreProyecto'=> $nombreProyecto,
            'descripción'=> $descripción,
            'modulos'=> $modulos
        ]);

    }
}