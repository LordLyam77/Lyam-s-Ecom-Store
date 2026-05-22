<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Store</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <nav class="bg-black text-white p-4 flex justify-between items-center">

        <h1 class="text-2xl font-bold">
            My Store
        </h1>

        <div class="space-x-4">

            <a href="/" class="hover:text-gray-300">
                Home
            </a>

@auth

    @if(auth()->user()->role === 'admin')

        <a 
            href="/products/create"
            class="bg-white text-black px-4 py-2 rounded-lg font-semibold hover:bg-gray-200 transition"
        >
            Add Product
        </a>

    @endif

@endauth

            @auth

                <span>
                    {{ auth()->user()->name }}
                </span>

                <form 
                    action="/logout"
                    method="POST"
                    class="inline"
                >
                    @csrf

                    <button type="submit">
                        Logout
                    </button>
                </form>

            @else

                <a href="/login">
                    Login
                </a>

                <a href="/register">
                    Register
                </a>

            @endauth


            <a 
    href="/cart"
    class="hover:text-gray-300 transition"
>
    Cart
</a>

        </div>

    </nav>

    @if(session('success'))

    <div class="max-w-7xl mx-auto px-6 mt-6">

        <div class="bg-green-500 text-white p-4 rounded-xl shadow">
            {{ session('success') }}
        </div>

    </div>

@endif

    <div class="p-6">

        @yield('content')

    </div>

</body>
</html>