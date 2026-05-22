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

<div class="bg-white rounded-3xl shadow-2xl p-12">

    <!-- Welcome -->
    <div class="text-center">

        <div class="text-7xl mb-6">
            🛍️
        </div>

        <h1 class="text-5xl font-extrabold mb-4">
            Welcome Back, {{ auth()->user()->name }}
        </h1>

        <p class="text-gray-600 text-xl max-w-2xl mx-auto">
            Your modern Laravel e-commerce platform is ready. 
            Browse products, manage your cart, and explore your store.
        </p>

    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">

        <!-- Shop -->
        <a 
            href="/"
            class="bg-black text-white rounded-3xl p-8 hover:scale-105 transition shadow-xl"
        >

            <div class="text-5xl mb-4">
                🛒
            </div>

            <h2 class="text-3xl font-extrabold mb-2">
                Go To Shop
            </h2>

            <p class="text-gray-300">
                Browse all available products in your store.
            </p>

        </a>

        <!-- Cart -->
        <a 
            href="/cart"
            class="bg-blue-500 text-white rounded-3xl p-8 hover:scale-105 transition shadow-xl"
        >

            <div class="text-5xl mb-4">
                🧺
            </div>

            <h2 class="text-3xl font-extrabold mb-2">
                My Cart
            </h2>

            <p class="text-blue-100">
                View products added to your cart.
            </p>

        </a>

        <!-- Admin -->
        @if(auth()->user()->role === 'admin')

            <a 
                href="/products/create"
                class="bg-green-500 text-white rounded-3xl p-8 hover:scale-105 transition shadow-xl"
            >

                <div class="text-5xl mb-4">
                    ⚙️
                </div>

                <h2 class="text-3xl font-extrabold mb-2">
                    Admin Panel
                </h2>

                <p class="text-green-100">
                    Add and manage store products.
                </p>

            </a>

        @endif

    </div>

    <!-- Store Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-14">

        <div class="bg-gray-100 rounded-3xl p-8 text-center shadow">

            <h2 class="text-5xl font-extrabold">
                {{ \App\Models\Product::count() }}
            </h2>

            <p class="text-gray-600 mt-3 text-lg">
                Products
            </p>

        </div>

        <div class="bg-gray-100 rounded-3xl p-8 text-center shadow">

            <h2 class="text-5xl font-extrabold">
                {{ \App\Models\Order::count() }}
            </h2>

            <p class="text-gray-600 mt-3 text-lg">
                Orders
            </p>

        </div>

        <div class="bg-gray-100 rounded-3xl p-8 text-center shadow">

            <h2 class="text-5xl font-extrabold">
                {{ \App\Models\User::count() }}
            </h2>

            <p class="text-gray-600 mt-3 text-lg">
                Users
            </p>

        </div>

    </div>

</div>

@endsection
</body>
</html>