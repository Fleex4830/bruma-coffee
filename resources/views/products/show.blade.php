@extends('layouts.app')

@section('title', $product->name . ' | Bruma Coffee')

@section('content')

    <section class="container mx-auto px-6 py-16">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">

            {{-- Imagen del producto --}}
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm">

                <div class="aspect-square flex items-center justify-center bg-coffee">
                    <span class="text-cream/50 text-lg">
                        Imagen del producto
                    </span>
                </div>

            </div>

            {{-- Tarjeta del producto --}}
            <div>

                {{-- categoria y marca --}}
                <div class="flex items-center gap-3 mb-4">

                    <span class="text-lg text-brand font-semibold">
                        {{ $product->category->name }}
                    </span>

                    <span class="text-sm text-coffee/60 border-l border-coffee/20 pl-3">
                        {{ $product->brand->name }}
                    </span>

                </div>

                {{-- Nombre --}}
                <h1 class="text-4xl font-bold text-coffee mb-4">
                    {{ $product->name }}
                </h1>

                {{-- Precio --}}
                <p class="text-3xl font-bold text-brand mb-6">
                    {{ number_format($product->price, 2, ',', '.') }} €
                </p>

                {{-- descripcion del prodcuto  --}}
                <p class="text-coffee leading-relaxed mb-8">
                    {{ $product->description }}
                </p>

                {{-- Características del producto --}}
                @if ($product->category->name === 'Café')

                    <div class="border-t border-coffee/10 pt-6 mb-8">

                        <h2 class="text-lg font-semibold text-coffee mb-4">
                            Características del café
                        </h2>

                        <div class="grid grid-cols-2 gap-4">

                            <div>
                                <p class="text-sm text-coffee/60">Región</p>
                                <p class="font-medium text-coffee">
                                    {{ $product->region?->name ?? 'No especificada' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-coffee/60">Presentación</p>
                                <p class="font-medium text-coffee">
                                    {{ $product->presentation }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-coffee/60">Tueste</p>
                                <p class="font-medium text-coffee">
                                    {{ $product->roast_type }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-coffee/60">Intensidad</p>
                                <p class="font-medium text-coffee">
                                    {{ $product->intensity }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-coffee/60">Cafeína</p>
                                <p class="font-medium text-coffee">
                                    {{ $product->caffeine_type }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-coffee/60">Peso</p>
                                <p class="font-medium text-coffee">
                                    {{ $product->weight }} g
                                </p>
                            </div>

                        </div>

                    </div>

                @endif

                {{-- Disponibilidad --}}
                <div class="border-t border-coffee/10 pt-6 mb-8">

                    @if ($product->stock > 0)

                        <p class="text-brand font-semibold">
                            Disponible
                        </p>

                        <p class="text-sm text-coffee/60">
                            {{ $product->stock }} unidades disponibles
                        </p>

                    @else

                        <p class="text-danger font-semibold">
                            Producto agotado
                        </p>

                    @endif

                </div>

                {{-- agregar al carrito  --}}
                <button type="button"
                    class="w-full rounded-lg bg-gold px-6 py-3 font-semibold text-cream hover:brightness-90 transition">
                    Añadir al carrito
                </button>

            </div>

        </div>

    </section>

@endsection