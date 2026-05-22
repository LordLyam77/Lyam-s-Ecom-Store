<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
@extends('layouts.app')

@section('content')

<!-- Top Banner -->
<div class="bg-gradient-to-r from-purple-600 via-pink-500 to-red-500 rounded-3xl p-10 text-white mb-12 shadow-2xl">

    <div class="max-w-3xl">

        <h1 class="text-5xl font-extrabold leading-tight">
            Upgrade Your Lifestyle With Premium Products
        </h1>

        <p class="text-xl mt-5 text-white/90">
            Explore trending products, modern tech, fashion, and exclusive collections only at Lyam Ecom Store.
        </p>

        <div class="mt-8 flex gap-4">

            <a 
                href="#products"
                class="bg-white text-black px-8 py-4 rounded-2xl font-bold hover:scale-105 transition"
            >
                Shop Now
            </a>

            @auth

                @if(auth()->user()->role === 'admin')

                    <a 
                        href="/products/create"
                        class="border-2 border-white px-8 py-4 rounded-2xl font-bold hover:bg-white hover:text-black transition"
                    >
                        Add Product
                    </a>

                @endif

            @endauth

        </div>

    </div>

</div>

<!-- Section Header -->
<div 
    id="products"
    class="flex justify-between items-center mb-10"
>

    <div>

        <h2 class="text-4xl font-extrabold">
            Featured Products
        </h2>

        <p class="text-gray-500 mt-2">
            Handpicked premium items for you.
        </p>

    </div>

    <div class="bg-black text-white px-6 py-3 rounded-2xl shadow-lg">
        {{ $products->count() }} Products
    </div>

</div>

<!-- Products Grid -->
@if($products->count() > 0)

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

        @foreach($products as $product)

            <div class="bg-white rounded-3xl shadow-xl overflow-hidden hover:scale-[1.02] transition duration-300">

                <!-- Product Image -->
                <div class="relative">

                    @if($product->image)

                        <img 
                            src="{{ asset('storage/' . $product->image) }}"
                            class="w-full h-72 object-cover"
                        >

                    @else

                        <div class="w-full h-72 bg-gray-200 flex items-center justify-center text-gray-400">
                            No Image
                        </div>

                    @endif

                    <div class="absolute top-4 left-4 bg-black text-white px-4 py-1 rounded-full text-sm font-bold shadow">
                        Premium
                    </div>

                </div>

                <!-- Product Content -->
                <div class="p-6">

                    <!-- Product Name -->
                    <a href="/products/{{ $product->id }}">

                        <h2 class="text-2xl font-extrabold hover:text-purple-600 transition">
                            {{ $product->name }}
                        </h2>

                    </a>

                    <!-- Description -->
                    <p class="text-gray-600 mt-3 line-clamp-3">
                        {{ $product->description }}
                    </p>

                    <!-- Price + Stock -->
                    <div class="flex justify-between items-center mt-6">

                        <div>

                            <p class="text-3xl font-extrabold text-black">
                                ₹{{ $product->price }}
                            </p>

                            <p class="text-sm text-gray-500 mt-1">
                                Stock: {{ $product->stock }}
                            </p>

                        </div>

                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-3 mt-8">

                        <!-- Add To Cart -->
                        <form 
                            action="/cart/add/{{ $product->id }}"
                            method="POST"
                            class="flex-1"
                        >

                            @csrf

                            <button 
                                type="submit"
                                class="w-full bg-black text-white py-3 rounded-2xl font-bold hover:bg-gray-800 transition"
                            >
                                Add To Cart
                            </button>

                        </form>

                        <!-- Admin Buttons -->
                        @auth

                            @if(auth()->user()->role === 'admin')

                                <a 
                                    href="/products/{{ $product->id }}/edit"
                                    class="bg-blue-500 text-white px-5 py-3 rounded-2xl hover:bg-blue-600 transition font-bold"
                                >
                                    Edit
                                </a>

                                <form 
                                    action="/products/{{ $product->id }}"
                                    method="POST"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button 
                                        type="submit"
                                        class="bg-red-500 text-white px-5 py-3 rounded-2xl hover:bg-red-600 transition font-bold"
                                    >
                                        Delete
                                    </button>

                                </form>

                            @endif

                        @endauth

                    </div>

                </div>

            </div>

        @endforeach

    </div>

@else

    <!-- Empty State -->
    <div class="bg-white rounded-3xl shadow-xl p-16 text-center">

        <div class="text-7xl mb-6">
            🛒
        </div>

        <h2 class="text-4xl font-extrabold mb-4">
            No Products Found
        </h2>

        <p class="text-gray-600 text-lg mb-8">
            Your store is empty right now. Start by adding your first product.
        </p>

        @auth

            @if(auth()->user()->role === 'admin')

                <a 
                    href="/products/create"
                    class="bg-black text-white px-8 py-4 rounded-2xl font-bold hover:bg-gray-800 transition"
                >
                    Add Product
                </a>

            @endif

        @endauth

    </div>

@endif

@endsection
</body>
</html>