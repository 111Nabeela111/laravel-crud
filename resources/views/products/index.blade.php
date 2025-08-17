@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-700">Products</h1>
</div>

<div class="overflow-x-auto shadow-md rounded-lg bg-white">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-gray-600 font-medium">Name</th>
                <th class="px-6 py-3 text-left text-gray-600 font-medium">Description</th>
                <th class="px-6 py-3 text-left text-gray-600 font-medium">Price</th>
                <th class="px-6 py-3 text-center text-gray-600 font-medium">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($products as $product)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">{{ $product->name }}</td>
                <td class="px-6 py-4">{{ $product->description }}</td>
                <td class="px-6 py-4">${{ $product->price }}</td>
                <td class="px-6 py-4 text-center space-x-2">
                    <a href="{{ route('products.edit', $product->id) }}" 
                       class="inline-flex items-center bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded transition">
                       <i data-feather="edit" class="w-4 h-4 mr-1"></i> Edit
                    </a>

                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="inline-flex items-center bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition"
                                onclick="return confirm('Are you sure you want to delete this product?')">
                            <i data-feather="trash" class="w-4 h-4 mr-1"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($products->isEmpty())
    <p class="p-6 text-center text-gray-500">No products found.</p>
    @endif
</div>
@endsection
