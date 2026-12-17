<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>@yield('title', 'Bruma Coffee')</title>
</head>

<body class="bg-cream text-coffee font-sans">

    <header class="bg-brand text-warm-white">
        <nav class="container mx-auto flex items-center justify-between px-6 py-4">

            <a href="{{ route('home') }}" class="text-2xl font-bold tracking-wide">
                Bruma Coffee
            </a>

            <ul class="flex items-center gap-8">
                <li><a href="{{ route('home') }}" class="text-base hover:text-terracotta">Inicio</a></li>
                <li><a href="{{route('products.index')}}" class="text-base hover:text-terracotta">Productos</a></li>
                <li><a href="#" class="text-base hover:text-terracotta">Nuestra historia</a></li>
                <li><a href="#" class="text-base hover:text-terracotta">Contacto</a></li>
            </ul>

            <div class="flex items-center gap-6">
                <a href="#" class="text-base hover:text-terracotta">Mi cuenta</a>
                <a href="#" class="text-base hover:text-terracotta">Carrito</a>
            </div>

        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-brand text-warm-white text-center py-6 mt-12">
        <p class="text-sm">
            &copy; {{ date('Y') }} Bruma Coffee. Todos los derechos reservados.
        </p>
    </footer>

</body>

</html>