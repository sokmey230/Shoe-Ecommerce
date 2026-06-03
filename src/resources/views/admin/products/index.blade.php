@extends('layouts.app')
@section('title', 'Manage Products')

@section('content')
<div class="bg-[#0a0a0a] min-h-screen text-white">
    <div class="border-b border-gray-800 px-12 py-10 flex justify-between items-center">
        <div>
            <p class="text-[#00d4d4] uppercase tracking-widest text-sm mb-2">Admin</p>
            <h1 class="text-4xl font-black">MANAGE PRODUCTS</h1>
            <p class="text-gray-500 mt-1">{{ $products->count() }} products total</p>
        </div>
        <a href="{{ route('admin.products.create') }}"
            class="bg-[#00d4d4] text-black px-6 py-3 rounded-lg font-bold hover:opacity-90 transition">
            + Add Product
        </a>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-12">
        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if($products->isEmpty())
            <div class="bg-[#111] border border-gray-800 rounded-xl p-12 text-center">
                <div class="text-6xl mb-4">👟</div>
                <h2 class="text-xl font-bold mb-2">No products yet</h2>
                <p class="text-gray-500 mb-6">Start adding products to your store.</p>
                <a href="{{ route('admin.products.create') }}"
                    class="bg-[#00d4d4] text-black px-6 py-3 rounded-lg font-bold hover:opacity-90 transition">
                    + Add First Product
                </a>
            </div>
        @else
            <div class="bg-[#111] border border-gray-800 rounded-xl overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="border-b border-gray-800 bg-[#0a0a0a]">
                        <tr>
                            <th class="text-left px-6 py-4 font-medium text-gray-400">Product</th>
                            <th class="text-left px-6 py-4 font-medium text-gray-400">Brand</th>
                            <th class="text-left px-6 py-4 font-medium text-gray-400">Category</th>
                            <th class="text-left px-6 py-4 font-medium text-gray-400">Price</th>
                            <th class="text-left px-6 py-4 font-medium text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @foreach($products as $product)
                            <tr class="hover:bg-[#1a1a1a] transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 bg-[#1a1a1a] rounded-lg overflow-hidden flex-shrink-0">
                                            @if($product->image)
                                                <img src="/uploads/{{ $product->image }}" alt="{{ $product->name }}"
                                                    class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-600">👟</div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-medium text-white">{{ $product->name }}</p>
                                            <p class="text-xs text-gray-500">ID: #{{ $product->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-400">{{ $product->brand }}</td>
                                <td class="px-6 py-4">
                                    <span class="bg-[#1a1a1a] text-gray-400 px-2 py-1 rounded text-xs">
                                        {{ $product->category?->name ?? 'No category' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-[#00d4d4] font-black">${{ number_format($product->price, 2) }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-3">
                                        <a href="{{ route('products.show', $product->id) }}"
                                            class="text-gray-400 hover:text-white transition text-xs border border-gray-700 px-2 py-1 rounded hover:border-gray-500">
                                            View
                                        </a>
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                            class="text-blue-400 hover:text-blue-300 transition text-xs border border-blue-400/30 px-2 py-1 rounded hover:border-blue-400">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                            onsubmit="return confirm('Delete this product?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-400 hover:text-red-300 transition text-xs border border-red-400/30 px-2 py-1 rounded hover:border-red-400">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection