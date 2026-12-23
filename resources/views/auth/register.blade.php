@extends('layouts.app')

@section('title', 'Crear cuenta | Bruma Coffee')

@section('content')

<section class="min-h-screen flex items-center justify-center px-6 py-16">

    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-sm p-8 md:p-12">

        {{-- titulo --}}
        <div class="text-center mb-10">

            <h1 class="text-3xl font-bold text-coffee mb-3">
                Crear una cuenta
            </h1>

            <hr>
            <br>

            <p class="text-coffee/60">
                Regístrate para disfrutar de Bruma Coffee.
            </p>

        </div>

        {{-- Errores generales del formulario --}}
        @if ($errors->any())

            <div class="mb-6 rounded-lg bg-red-100 p-4 text-danger">

                <p class="font-semibold mb-2">
                    Hay algunos errores en el formulario:
                </p>

                <ul class="list-disc pl-5">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        {{-- Formulario --}}
        <form action="{{ route('register.store') }}" method="POST">

            @csrf

            {{-- nombre y apellidos --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                {{-- Nombre --}}
                <div>

                    <label for="name" class="block text-sm font-medium text-coffee mb-2">
                        Nombre
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        class="w-full rounded-lg border border-coffee/20 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand"
                        placeholder="Tu nombre"
                        required
                    >

                    @error('name')
                        <p class="mt-1 text-sm text-danger">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- apellidos --}}
                <div>

                    <label for="last_name" class="block text-sm font-medium text-coffee mb-2">
                        Apellidos
                    </label>

                    <input
                        type="text"
                        name="last_name"
                        id="last_name"
                        value="{{ old('last_name') }}"
                        class="w-full rounded-lg border border-coffee/20 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand"
                        placeholder="Tus apellidos"
                    >

                    @error('last_name')
                        <p class="mt-1 text-sm text-danger">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>

            {{-- seccion de correo y telefono --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                {{-- Correo electronico --}}
                <div>

                    <label for="email" class="block text-sm font-medium text-coffee mb-2">
                        Correo electrónico
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        class="w-full rounded-lg border border-coffee/20 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand"
                        placeholder="correo@ejemplo.com"
                        required
                    >

                    @error('email')
                        <p class="mt-1 text-sm text-danger">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- telefono --}}
                <div>

                    <label for="phone" class="block text-sm font-medium text-coffee mb-2">
                        Teléfono
                    </label>

                    <input
                        type="tel"
                        name="phone"
                        id="phone"
                        value="{{ old('phone') }}"
                        class="w-full rounded-lg border border-coffee/20 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand"
                        placeholder="Tu teléfono"
                    >

                    @error('phone')
                        <p class="mt-1 text-sm text-danger">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>

            {{-- direccion --}}
            <div class="mb-6">

                <label for="address" class="block text-sm font-medium text-coffee mb-2">
                    Dirección
                </label>

                <input
                    type="text"
                    name="address"
                    id="address"
                    value="{{ old('address') }}"
                    class="w-full rounded-lg border border-coffee/20 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand"
                    placeholder="Tu dirección"
                >

                @error('address')
                    <p class="mt-1 text-sm text-danger">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Contraseña --}}
            <div class="mb-6">

                <label for="password" class="block text-sm font-medium text-coffee mb-2">
                    Contraseña
                </label>

                <div class="relative">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="w-full rounded-lg border border-coffee/20 px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-brand"
                        placeholder="Crea una contraseña"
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
                    <p class="mt-1 text-sm text-danger">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Confirmar contraseña --}}
            <div class="mb-8">

                <label for="password_confirmation" class="block text-sm font-medium text-coffee mb-2">
                    Confirmar contraseña
                </label>

                <div class="relative">

                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="w-full rounded-lg border border-coffee/20 px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-brand"
                        placeholder="Repite tu contraseña"
                        required
                    >

                    <button
                        type="button"
                        onclick="togglePassword('password_confirmation', this)"
                        class="absolute inset-y-0 right-4 flex items-center text-coffee/60 hover:text-brand"
                        aria-label="Mostrar contraseña"
                    >
                        <span class="eye-icon">👁</span>
                    </button>

                </div>

            </div>

            {{-- boton para crear cuenta --}}
            <button
                type="submit"
                class="w-full rounded-lg bg-brand px-6 py-3 font-semibold text-cream hover:brightness-90 transition"
            >
                Crear cuenta
            </button>

        </form>

    </div>

</section>

@endsection