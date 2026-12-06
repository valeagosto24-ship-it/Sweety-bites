@extends('layout.app')
@section('titulo', 'inicio')
@section('contenido')
<section class="Banner">
    

</section>
<section>
    <h3>Postres hechos con amor</h3>
    <h2>Pequeños placeres</h2>
    <h2>Grandes momentos</h2>

    <p>{{ $descripción }}</p>
     <button type= "button">Agregar producto</button>
</section>

<section>
    <h4>nuestros</h4>
    <h2>Productos destacados</h2>

 @foreach ($produc as $produc)
        <li>{{ $produc }}</li>
        <button type= "button">Agregar producto</button>
        @endforeach
              
</section>

<section>
    <h4>Personaliza tu postre</h4>
    <h2>¡Tu antojo, tus reglas!</h2>
    <h4>Elige, combina y disfruta un postre hecho a tu medida</h4>
    <button type= "button">Personalizar ahora</button>
</section>

<section>
    <h4>Pagos seguros</h4>
    <h5>Tu compra protegida</h5>
    <h4>Productos frescos</h4>
    <h5>Hechos al momento</h5>
    <h4>Atención personalizada</h4>
    <h5>Siempre para ti</h5>
</section>
@endsection
