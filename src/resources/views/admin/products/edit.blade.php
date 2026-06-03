@extends('layouts.app')
@section('title', 'Edit Product')

@section('content')
<div class="bg-[#0a0a0a] min-h-screen text-white">
    <div class="border-b border-gray-800 px-12 py-10">
        <p class="text-[#00d4d4] uppercase tracking-widest text-sm mb-2">Admin</p>
        <h1 class="text-4xl font-black">EDIT PRODUCT</h1>
    </div>

    <div class="max-w-3xl mx-auto px-6 py-12">
        <div class="bg-[#111] border border-gray-800 rounded-xl p-8">
            @if($errors->any())
                <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-3 rounded-lg mb-6 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.products.update', $product->id) }}"
                enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Name</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                        class="w-full bg-[#1a1a1a] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-[#00d4d4] transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Brand</label>
                    <input type="text" name="brand" value="{{ old('brand', $product->brand) }}"
                        class="w-full bg-[#1a1a1a] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-[#00d4d4] transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Price</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" required
                        class="w-full bg-[#1a1a1a] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-[#00d4d4] transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Category</label>
                    <select name="category_id"
                        class="w-full bg-[#1a1a1a] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-[#00d4d4] transition">
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full bg-[#1a1a1a] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-[#00d4d4] transition">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-400 mb-2">
                        Sizes & Stock <span class="text-gray-600">(format: 42:10,43:5)</span>
                    </label>
                    <input type="text" name="sizes"
                        value="{{ old('sizes', $product->sizes->map(fn($s) => $s->size.':'.$s->stock)->join(',')) }}"
                        placeholder="42:10,43:5,44:8"
                        class="w-full bg-[#1a1a1a] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-[#00d4d4] transition">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Image</label>
                    @if($product->image)
                        <img src="/uploads/{{ $product->image }}" alt="{{ $product->name }}"
                            class="w-24 h-24 object-cover rounded-lg mb-3">
                    @endif
                    <input type="file" name="image" accept="image/*"
                        class="w-full bg-[#1a1a1a] border border-gray-700 text-white rounded-lg px-4 py-3">
                </div>

                <div class="md:col-span-2 flex gap-4">
                    <button type="submit"
                        class="bg-[#00d4d4] text-black px-6 py-3 rounded-lg font-bold hover:opacity-90 transition">
                        Update Product
                    </button>
                    <a href="{{ route('admin.products.index') }}"
                        class="border border-gray-700 text-gray-400 px-6 py-3 rounded-lg font-medium hover:border-gray-500 transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection