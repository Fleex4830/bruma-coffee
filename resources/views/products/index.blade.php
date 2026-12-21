@extends('layouts.app')

@section('title', 'Productos | Bruma Coffee')

@section('content')

    <section class="container mx-auto px-6 py-16">

        <div class="mb-12 ">

            <h1 class="text-4xl font-bold text-coffee mb-4">
                Nuestro catálogo
            </h1>

            <p class="text-coffee text-lg">
                Descubre nuestra selección de cafés, cafeteras y accesorios.
            </p>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">

            {{-- BARRA LATERAL DE FILTROS --}}
            <aside class="lg:col-span-1">

                <div class="bg-white rounded-lg shadow-sm p-6">

                    <h2 class="flex items-center justify-center gap-2 text-xl font-bold text-coffee mb-6">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M12 2C7.6 2 4 6.1 4 12s3.6 10 8 10 8-4.1 8-10S16.4 2 12 2zm3.2 4.3c.6.8.9 1.9.9 3.1 0 2.1-1 3.7-2.6 4.7-1.6 1-2.6 2.1-2.6 3.5 0 .7.2 1.4.5 1.9-2-.7-3.4-3-3.4-6.3 0-3.8 2.2-7.1 5.3-8.4.7-.3 1.4-.4 1.9-.4z" />
                        </svg>
                        <span>Filtrar productos</span>
                    </h2>

                    <hr>
                    <br>
                
                        {{-- buscador de los productos--}}
                        <div class="mb-6">

                            <h3 class="font-semibold text-coffee mb-3">
                                Buscar producto
                            </h3>

                            <form method="GET" action="{{ route('products.index') }}">
                                

                                {{-- conservamos los filtros colocados--}}
                                @foreach (request()->except('search') as $key => $value)

                                    @if (is_array($value))

                                        @foreach ($value as $item)
                                            <input type="hidden" name="{{ $key }}[]" value="{{ $item }}">
                                        @endforeach

                                    @else

                                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">

                                    @endif

                                @endforeach

                                <input
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Buscar productos..."
                                    class="w-full rounded-lg border border-coffee/20 bg-white px-3 py-2 text-coffee" >

                                <button type="submit"
                                    class="mt-4 w-full rounded-lg bg-brand px-4 py-2 text-cream font-semibold hover:brightness-90 transition">
                                    Buscar
                                </button>

                            </form>

                        </div>
                    <form method="GET" action="{{ route('products.index') }}">

                            {{-- forma de no perder los filtro aplicados--}}
                            @foreach (request()->except([
                                'category',
                                'brands',
                                'regions',
                                'presentations',
                                'roast_type',
                                'intensity'
                            ]) as $key => $value)

                                @if (is_array($value))

                                    @foreach ($value as $item)
                                        <input type="hidden" name="{{ $key }}[]" value="{{ $item }}">
                                    @endforeach

                                @else

                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">

                                @endif

                            @endforeach

                        {{-- Filtro de las categorias --}}
                        <div class="mb-6">

                            <h3 class="font-semibold text-coffee mb-3">
                                Categoría
                            </h3>

                            <div class="space-y-2">
                                <select name="category" id="category"
                                    class="w-auto rounded-lg border border-coffee/20 bg-white px-3 py-2 text-coffee">

                                    <option value="">Todas las categorías</option>

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                        </div>

                        {{-- Filtro para las marcas--}}
                        <div class="mb-6">

                            <h3 class="font-semibold text-coffee mb-3">
                                Marca
                            </h3>

                            <div class="space-y-2">

                                @foreach ($brands as $brand)

                                    <label class="flex items-center gap-2 text-coffee">

                                        <input
                                            type="checkbox"
                                            name="brands[]"
                                            value="{{ $brand->id }}"
                                            {{ in_array($brand->id, (array) request('brands', [])) ? 'checked' : '' }}>

                                        {{ $brand->name }}

                                    </label>

                                @endforeach

                            </div>

                        </div>

                        {{-- Filtro para las regiones --}}
                        <div class="mb-6">

                            <h3 class="font-semibold text-coffee mb-3">
                                Región
                            </h3>

                            <div class="space-y-2">

                                @foreach ($regions as $region)

                                    <label class="flex items-center gap-2 text-coffee">

                                        <input
                                            type="checkbox"
                                            name="regions[]"
                                            value="{{ $region->id }}"
                                            {{ in_array($region->id, (array) request('regions', [])) ? 'checked' : '' }} >

                                        {{ $region->name }}

                                    </label>

                                @endforeach

                            </div>

                        </div>

                        {{-- Filtro por presentacion --}}
                        <div class="mb-6">

                            <h3 class="font-semibold text-coffee mb-3">
                                Presentación
                            </h3>

                            <div class="space-y-2">

                                    @foreach ($presentations as $presentation)

                                        <label class="flex items-center gap-2 text-coffee">

                                            <input
                                                type="checkbox"
                                                name="presentations[]"
                                                value="{{ $presentation }}"
                                                {{ in_array($presentation, (array) request('presentations', [])) ? 'checked' : '' }}
                                            >

                                            {{ $presentation }}

                                        </label>

                                    @endforeach

                                </div>

                        </div>

                        {{-- Filtro por el tipo de tueste --}}
                        <div class="mb-6">

                            <h3 class="font-semibold text-coffee mb-3">
                                Tueste
                            </h3>

                            <div class="space-y-2">

                                @foreach ($roast_types as $roast)

                                    <label class="flex items-center gap-2 text-coffee">

                                        <input
                                            type="checkbox"
                                            name="roast_type[]"
                                            value="{{ $roast }}"
                                            {{ in_array($roast, (array) request('roast_type', [])) ? 'checked' : '' }}>

                                        {{ $roast }}

                                    </label>

                                @endforeach

                            </div>

                        </div>

                        {{-- FIltro pa intensidad dle cafe --}}
                        <div>

                            <h3 class="font-semibold text-coffee mb-3">
                                Intensidad
                            </h3>

                            <div class="space-y-2">

                                @foreach ($intensity as $intense)

                                    <label class="flex items-center gap-2 text-coffee">

                                        <input
                                            type="checkbox"
                                            name="intensity[]"
                                            value="{{ $intense }}"
                                            {{ in_array($intense, (array) request('intensity', [])) ? 'checked' : '' }}>

                                        {{ $intense }}

                                    </label>

                                @endforeach

                            </div>

                        </div>
                        <div class=" grid grid-cols-2 gap-4"> 
                            <a href="{{ route('products.index') }}"
                                class="mt-4 w-full rounded-lg bg-danger px-4 py-2 text-cream font-semibold hover:brightness-90 transition">
                                Limpiar filtros
                            </a>
                            <button type="submit"
                                class="mt-4 w-full rounded-lg bg-brand px-4 py-2 text-cream font-semibold hover:brightness-90 transition">
                                Aplicar filtros
                            </button>
                        </div>
                        
                    </form>
                </div>

            </aside>

            {{-- grid derecho de prodcutos --}}
            <div class="lg:col-span-3">

                {{-- div que contiene el select de ordenacion --}}
                <div class="flex items-center justify-between mb-6">

                    <p class="text-coffee">
                        {{ $products->total() }} productos encontrados
                    </p>

                    

                    <form method="GET" action="{{ route('products.index') }}">

                        {{-- Conservamos los filtros activos --}}
                        @foreach (request()->except('sort') as $key => $value)

                            @if (is_array($value))

                                @foreach ($value as $item)
                                    <input type="hidden" name="{{ $key }}[]" value="{{ $item }}">
                                @endforeach

                            @else

                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">

                            @endif

                        @endforeach

                        <select
                            name="sort"
                            onchange="this.form.submit()"
                            class="border border-coffee/20 rounded-lg px-4 py-2 bg-white text-coffee">

                            <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>
                                Más recientes
                            </option>

                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                                Precio: menor a mayor
                            </option>

                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                                Precio: mayor a menor
                            </option>

                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>
                                Nombre: A-Z
                            </option>

                        </select>

                    </form>

                </div>

                {{-- presetacion por producto --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-8">

                    @forelse ($products as $product)

                        <article class="bg-cream rounded-lg shadow-sm overflow-hidden">

                            {{-- IMAGEN --}}
                            <div class="h-56 bg-coffee flex items-center justify-center">
                                <span class="text-cream text-sm">
                                    Imagen del producto
                                </span>
                            </div>

                            {{-- parte de la informacion --}}
                            <div class="p-5">

                                <p class="text-sm text-coffee mb-2">
                                    {{ $product->category->name }} · {{ $product->brand->name }}
                                </p>

                                <h2 class="text-xl font-semibold text-coffee mb-3">
                                    {{ $product->name }}
                                </h2>

                                {{--si el producto es un tipo de cafe mostrare estas opciones --}}
                                @if ($product->category->name === 'Café')

                                    <div class="text-sm text-coffee space-y-1 mb-4">

                                        <p>Presentación: {{ $product->presentation }}</p>

                                        <p>Tueste: {{ $product->roast_type }}</p>

                                        <p>Peso: {{ $product->weight }} g</p>

                                    </div>

                                @elseif ($product->category->name === 'Cafeteras')
                                    <div class="text-sm text-coffee space-y-1 mb-4">
                                        {{-- Str::limit nos permite acortr la informacion --}}
                                        <p>Descripcion: {{ Str::limit($product->description, 90) }}</p>

                                    </div>
                                @endif
                                {{--precio de cada producto --}}
                                <p class="text-lg font-bold text-coffee mb-4">
                                    {{ number_format($product->price, 2, ',', '.') }} €
                                </p>

                                <a href="{{route('products.show', $product)}}"
                                    class="inline-block bg-gold hover:brightness-90 text-cream px-5 py-2 rounded-lg transition">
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
                <hr>
                <div class=" mt-10 ">
                    {{ $products->links() }}
                </div>

            </div>

        </div>

    </section>

@endsection