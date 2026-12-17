@extends('layouts.app')

@section('title', 'Inicio | Bruma Coffee')

@section('content')

    {{-- HERO --}}
    <section class="bg-brand text-warm-white py-24 px-6 text-center">

        <h1 class="text-4xl md:text-6xl font-bold mb-6">
            El origen de un buen café
        </h1>

        <p class="text-lg md:text-xl text-beige mb-8">
            Descubre los sabores y aromas del café guatemalteco.
        </p>

        <a href="#productos"
            class="inline-block bg-terracotta hover:bg-coffee text-warm-white font-semibold px-8 py-3 rounded-lg transition">
            Descubrir nuestros cafés
        </a>

    </section>

    {{-- PRODUCTOS DESTACADOS --}}
    <section id="productos" class="container mx-auto px-6 py-16">

        <div class="text-center mb-12">

            <h2 class="text-3xl font-bold text-brand-dark mb-4">
                Nuestros cafés destacados
            </h2>

            <p class="text-base text-coffee">
                Descubre nuestra selección de café guatemalteco.
            </p>

        </div>

        {{-- Fichas de productos --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

            @forelse ($products as $product)

                <article class="bg-warm-white rounded-lg shadow-sm overflow-hidden">

                    {{-- Imagen --}}
                    <div class="h-56 bg-beige flex items-center justify-center">
                        <span class="text-coffee text-sm">
                            Imagen del producto
                        </span>
                    </div>

                    {{-- Información --}}
                    <div class="p-5">

                        <p class="text-sm text-coffee mb-2">
                            {{ $product->brand->name }}
                        </p>

                        <h3 class="text-xl font-semibold text-brand-dark mb-3">
                            {{ $product->name }}
                        </h3>

                        <p class="text-lg font-bold text-brand mb-4">
                            {{ number_format($product->price, 2, ',', '.') }} €
                        </p>

                        <a href="#"
                            class="inline-block bg-brand hover:bg-coffee text-warm-white px-5 py-2 rounded-lg transition">
                            Ver producto
                        </a>

                    </div>

                </article>

            @empty

                <p class="col-span-full text-center text-coffee">
                    No hay productos disponibles actualmente.
                </p>

            @endforelse

        </div>

    </section>

@endsection