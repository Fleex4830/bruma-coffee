<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>@yield('title', 'Bruma Coffee')</title>
</head>

<body class="bg-cream text-coffee font-sans">

    <header class="bg-coffee text-cream">

        <nav class="container mx-auto flex items-center justify-between px-6 py-4">

            <a href="{{ route('home') }}" class="text-2xl font-bold tracking-wide">
                Bruma Coffee
            </a>

            <ul class="flex items-center gap-8">

                <li>
                    <a href="{{ route('home') }}" class="text-base hover:text-gold transition">
                        Inicio
                    </a>
                </li>

                <li>
                    <a href="{{ route('products.index') }}" class="text-base hover:text-gold transition">
                        Productos
                    </a>
                </li>

                <li>
                    <a href="#" class="text-base hover:text-gold transition">
                        Nuestra historia
                    </a>
                </li>

                <li>
                    <a href="#" class="text-base hover:text-gold transition">
                        Contacto
                    </a>
                </li>

            </ul>

            <div class="flex items-center gap-6">

                {{-- Opciones para usuarios invitados --}}
                @guest

                    <a href="{{ route('login') }}" class="text-base hover:text-gold transition">
                        Iniciar sesión
                    </a>

                    <a href="{{ route('register') }}" class="text-base hover:text-gold transition">
                        Crear cuenta
                    </a>

                @endguest

                {{-- Opciones para usuarios autenticados --}}
                @auth

                    <a href="#" class="text-base hover:text-gold transition">
                        Mi cuenta
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="text-base hover:text-gold transition">
                            Cerrar sesión
                        </button>
                    </form>

                @endauth

                {{-- Carrito --}}
                <a href="#" class="text-base hover:text-gold transition">
                    Carrito
                </a>

            </div>

        </nav>

    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-coffee text-cream text-center py-6 mt-12">

        <p class="text-sm">
            &copy; {{ date('Y') }} Bruma Coffee. Todos los derechos reservados.
        </p>

    </footer>

</body>

</html>