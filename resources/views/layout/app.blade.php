<!DOCTYPE html>
<html lang="es">
    <head> 
        <meta charset="UTF-8">
        <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
        >
        <title>@yield('titulo') Sweety Bites</title>
    </head>
    <body>
        <header>
            <h1>{{ $nombreProyecto ?? 'sweety Bites'}}</h1>
            <nav aria-label="Navegación principal">
                <a href="/inicio">Inicio</a>
                <a href="{{route('productos')}}">Productos</a>
            </nav>

        <main>
            @yield('contenido')
        </main>
        <footer>
            <p>proyecto formativo de desarrollo web</p>
        </footer>
        </header>
    </body>
</html>

