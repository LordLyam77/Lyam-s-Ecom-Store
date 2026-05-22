<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=`device-width`, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @extends('layouts.app')

@section('content')

<h1 class="text-4xl font-extrabold mb-8">
    My Orders
</h1>

@if($orders->count() > 0)

    <div class="space-y-6">

        @foreach($orders as $order)

            <div class="bg-white rounded-2xl shadow-lg p-6">

                <div class="flex justify-between items-center">

                    <div>

                        <h2 class="text-2xl font-bold">
                            {{ $order->product->name }}
                        </h2>

                        <p class="text-gray-600 mt-2">
                            Quantity: {{ $order->quantity }}
                        </p>

                        <p class="text-gray-600">
                            Total: ₹{{ $order->total_price }}
                        </p>

                        <p class="text-gray-500 text-sm mt-2">
                            Ordered on:
                            {{ $order->created_at->format('d M Y - h:i A') }}
                        </p>

                    </div>

                    <div>

                        <span class="bg-yellow-500 text-white px-4 py-2 rounded-lg font-bold">
                            {{ ucfirst($order->status) }}
                        </span>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

@else

    <div class="bg-white rounded-2xl shadow-lg p-10 text-center">

        <h2 class="text-3xl font-bold mb-4">
            No Orders Yet
        </h2>

        <p class="text-gray-600 mb-6">
            Buy some products to see your orders here.
        </p>

        <a 
            href="/"
            class="bg-black text-white px-6 py-3 rounded-xl"
        >
            Shop Now
        </a>

    </div>

@endif

@endsection
    
</body>
</html>