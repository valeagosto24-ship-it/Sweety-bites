@extends('layout.app')
@section('titulo', 'productos')
@section('contenido')
<section>
    <h3>Nuestro menú</h3>
    <h2>Todos nuestros productos</h2>

     @foreach ($modulos as $modulos)
        <li>{{ $modulos }}</li>
    @endforeach
<br>

    @foreach ($productos as $producto)
        <li>{{ $producto }}</li>
    @endforeach
    <button type= "button">Agregar producto</button>
    
</section>
@endsection
    


