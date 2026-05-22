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

<h1 class="text-4xl font-extrabold mb-8">
    My Cart
</h1>

@if($cartItems->count() > 0)

    <div class="space-y-6">

        @php
            $total = 0;
        @endphp

        @foreach($cartItems as $item)

            @php
                $subtotal = $item->product->price * $item->quantity;
                $total += $subtotal;
            @endphp

            <div class="bg-white rounded-2xl shadow-lg p-6 flex justify-between items-center">

                <div>

                    <h2 class="text-2xl font-bold">
                        {{ $item->product->name }}
                    </h2>

                    <p class="text-gray-600">
                        Quantity: {{ $item->quantity }}
                    </p>

                    <p class="text-xl font-bold mt-2">
                        ₹{{ $subtotal }}
                    </p>

                </div>

            </div>

        @endforeach

        <div class="bg-white rounded-2xl shadow-lg p-6">

            <h2 class="text-3xl font-extrabold mb-4">
                Total: ₹{{ $total }}
            </h2>

            <form action="/checkout" method="POST">

                @csrf

                <button 
                    type="submit"
                    class="bg-black text-white px-8 py-4 rounded-xl hover:bg-gray-800 transition"
                >
                    Checkout
                </button>

            </form>

        </div>

    </div>

@else

    <div class="bg-white rounded-2xl shadow-lg p-10 text-center">

        <h2 class="text-3xl font-bold mb-4">
            Your Cart Is Empty
        </h2>

        <a 
            href="/"
            class="bg-black text-white px-6 py-3 rounded-xl"
        >
            Continue Shopping
        </a>

    </div>

@endif

@endsection
</body>
</html>