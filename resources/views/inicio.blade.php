@extends('layout.app')
@section('titulo', 'inicio')
@section('contenido')
<section>
    <h2>Administración de categorias</h2>

    <p>{{ $descripción }}</p>
</section>

<section>
    <h2>modulos del sistema</h2>

    <ul>
        @foreach ($modulos as $modulo)
        <li>{{ $modulo }}</li>
            
        @endforeach
    </ul>
</section>
@endsection
