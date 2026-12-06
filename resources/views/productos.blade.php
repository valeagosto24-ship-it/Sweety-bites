@extends('layout.app')
@section('titulo', 'productos')
@section('contenido')
<section>
    <h3>Nuestro menú</h3>
    <h2>Todos nuestros productos</h2>

     @foreach ($modulos as $modulos)
        <div class="filtros">
            <button type= "buttom"> {{ $modulos }}</button>
        </div>
    @endforeach
<br>

    @foreach ($productos as $producto)
        <li>{{ $producto }}</li>


    <button type= "button">Agregar producto</button>
    @endforeach
    
</section>
@endsection
    


