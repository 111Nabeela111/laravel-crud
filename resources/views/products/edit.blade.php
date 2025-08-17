@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6 text-center text-gray-700">Edit Product</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-gray-600 font-medium mb-1">Name:</label>
            <input type="text" name="name" id="name" value="{{ $product->name }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        <div>
            <label for="description" class="block text-gray-600 font-medium mb-1">Description:</label>
            <textarea name="description" id="description" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ $product->description }}</textarea>
        </div>

        <div>
            <label for="price" class="block text-gray-600 font-medium mb-1">Price:</label>
            <input type="number" name="price" id="price" value="{{ $product->price }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        <div class="text-center">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded transition inline-flex items-center">
                <i data-feather="edit" class="w-4 h-4 mr-1"></i> Update Product
            </button>
        </div>
    </form>
</div>
@endsection
