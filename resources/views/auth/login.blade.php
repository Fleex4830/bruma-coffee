@extends('layouts.app')

@section('title', 'Iniciar sesión | Bruma Coffee')

@section('content')

<section class="min-h-screen flex items-center justify-center px-6 py-16">

    <div class=" max-w-lg bg-white rounded-2xl shadow-sm p-8 md:p-12">

        {{-- Título --}}
        <div class="text-center mb-8">

            <h1 class="text-3xl font-bold text-coffee mb-3">
                Bienvenido de nuevo
            </h1>

            <p class="text-coffee/60">
                Inicia sesión para continuar disfrutando de Bruma Coffee.
            </p>

        </div>

        {{-- con any mostramos los errores del inicio de sesion si existen --}}
        @if ($errors->any())

            <div class="mb-6 rounded-lg bg-red-100 p-4 text-danger">

                <p class="font-semibold mb-2">
                    No se ha podido iniciar sesión:
                </p>

                <ul class="list-disc pl-5">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        {{-- Formulario --}}
        <form action="{{ route('login.authenticate') }}" method="POST">

            @csrf

            {{-- Correo electrónico --}}
            <div class="mb-6">

                <label for="email" class="block text-sm font-medium text-coffee mb-2">
                    Correo electrónico
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    class="w-full rounded-lg border border-coffee/20 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand"
                    placeholder="ejemplo@correo.com"
                    required
                >

                @error('email')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror

            </div>

            {{-- Contraseña --}}
            <div class="mb-8">

                <label for="password" class="block text-sm font-medium text-coffee mb-2">
                    Contraseña
                </label>

                <div class="relative">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="w-full rounded-lg border border-coffee/20 px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-brand"
                        placeholder="Introduce tu contraseña"
                        required
                    >

                    <button
                        type="button"
                        onclick="togglePassword('password', this)"
                        class="absolute inset-y-0 right-4 flex items-center text-coffee/60 hover:text-brand"
                        aria-label="Mostrar contraseña"
                    >
                        <span class="eye-icon">👁</span>
                    </button>

                </div>

                @error('password')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror

            </div>

            {{-- Botón de inicio de sesión --}}
            <button
                type="submit"
                class="w-full rounded-lg bg-brand px-6 py-3 font-semibold text-cream hover:brightness-90 transition"
            >
                Iniciar sesión
            </button>

        </form>

        {{-- Enlace al registro --}}
        <div class="text-center mt-8">

            <p class="text-sm text-coffee/60">
                ¿Todavía no tienes una cuenta?

                <a href="{{ route('register') }}" class="font-semibold text-brand hover:underline">
                    Crear cuenta
                </a>
            </p>

        </div>

    </div>

</section>

@endsection