<!DOCTYPE html>
<html lang="es">
    <head> 
        <meta charset="UTF-8">
        <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
        >
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=DM+Serif+Display:ital@0;1&family=Dancing+Script:wght@500;600;700&display=swap" rel="stylesheet">
        <title>@yield('titulo') Sweety Bites</title>
    </head>
    <body>
        <header>
            <header class="encabezado">
                <img src="{{asset ('Images/Tres-leches.jpg')}}">
            <h1>{{ $nombreProyecto ?? 'Sweety Bites'}}</h1>
            <nav aria-label="Navegación principal">
                <a href="/inicio">Inicio</a>
                <a href="{{route('productos')}}">Productos</a>
                <a href="{{route('nosotros')}}">Nosotros</a>
                <a href="{{route('contacto')}}">Contacto</a>
            </nav>

        <main>
            @yield('contenido')
        </main>
        <footer>
            <h3>Contactanos</h3>
            <P>+57 3259413204</P>
            <p>SweetyBites@gmail.com,</p>
            <p> Cali,colombia</p>

            <h3>Síguenos</h3>
            <h3>¡No te pierdas nuestras novedades! </h3>
            <input type="email" placeholder="tu correo">
            <button type="button">Enviar</button>

            <h6>Sweety Bites</h6>
        </footer>
        </header>
    </body>
</html>

