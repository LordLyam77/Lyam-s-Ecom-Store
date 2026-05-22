<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
</head>
<body>

@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto">

    <div class="bg-white rounded-2xl shadow-lg p-8">

        <h1 class="text-4xl font-extrabold mb-8">
            Edit Product
        </h1>

        <form 
            action="/products/{{ $product->id }}" 
            method="POST"
        >

            @csrf
            @method('PUT')

            <!-- Product Name -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    Product Name
                </label>

                <input 
                    type="text"
                    name="name"
                    value="{{ $product->name }}"
                    class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:ring-2 focus:ring-black"
                >

            </div>

            <!-- Description -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="5"
                    class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:ring-2 focus:ring-black"
                >{{ $product->description }}</textarea>

            </div>

            <!-- Price -->
            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">
                    Price
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="price"
                    value="{{ $product->price }}"
                    class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:ring-2 focus:ring-black"
                >

            </div>

            <!-- Stock -->
            <div class="mb-8">

                <label class="block text-gray-700 font-semibold mb-2">
                    Stock
                </label>

                <input
                    type="number"
                    name="stock"
                    value="{{ $product->stock }}"
                    class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:ring-2 focus:ring-black"
                >

            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="w-full bg-black text-white py-4 rounded-xl text-lg font-bold hover:bg-gray-800 transition"
            >
                Update Product
            </button>

        </form>

    </div>

</div>

@endsection

</body>
</html>