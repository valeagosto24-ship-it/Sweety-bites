@extends('layout.app')
@section('titulo', 'productos')
@section('contenido')
<section>
    <h1>OLEEEEEE</h1>

    @foreach ($productos as $producto)
        <li>{{ $producto }}</li>
    @endforeach
    <button type= "button">Agregar producto</button>

    <p> oleeeeeeeeeeeee</p>
</section>
@endsection
    


