@extends('layouts.app')

@section('title', 'Productos | Bruma Coffee')

@section('content')

    <section class="container mx-auto px-6 py-16">

        {{-- ENCABEZADO --}}
        <div class="text-center mb-12">

            <h1 class="text-4xl font-bold text-brand-dark mb-4">
                Nuestro catálogo
            </h1>

            <p class="text-coffee text-lg">
                Descubre nuestra selección de cafés, cafeteras y accesorios.
            </p>

        </div>

        {{-- LISTADO DE PRODUCTOS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

            @forelse ($products as $product)

                <article class="bg-warm-white rounded-lg shadow-sm overflow-hidden">

                    {{-- IMAGEN --}}
                    <div class="h-56 bg-beige flex items-center justify-center">
                        <span class="text-coffee text-sm">
                            Imagen del producto
                        </span>
                    </div>

                    {{-- INFORMACIÓN --}}
                    <div class="p-5">

                        <p class="text-sm text-coffee mb-2">
                            {{ $product->category->name }} · {{ $product->brand->name }}
                        </p>

                        <h2 class="text-xl font-semibold text-brand-dark mb-3">
                            {{ $product->name }}
                        </h2>

                        {{-- CARACTERÍSTICAS DE LOS CAFÉS --}}
                        @if ($product->category->name === 'Café')

                            <div class="text-sm text-coffee space-y-1 mb-4">

                                <p>Presentación: {{ $product->presentation }}</p>

                                <p>Tueste: {{ $product->roast_type }}</p>

                                <p>Peso: {{ $product->weight }} g</p>

                            </div>

                        @endif

                        <p class="text-lg font-bold text-brand">
                            {{ number_format($product->price, 2, ',', '.') }} €
                        </p>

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