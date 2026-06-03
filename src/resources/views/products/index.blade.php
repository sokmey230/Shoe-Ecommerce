@extends('layouts.app')
@section('title', 'All Products')

@section('content')
<div class="bg-[#0a0a0a] min-h-screen text-white">

    {{-- Header --}}
    <div class="border-b border-gray-800 px-12 py-12 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-[#00d4d4] opacity-5 rounded-full blur-3xl"></div>
        <p class="text-[#00d4d4] uppercase tracking-[0.3em] text-xs mb-3 font-semibold">Browse</p>
        <h1 class="text-5xl font-black uppercase">All Products</h1>
        <p class="text-gray-500 text-sm mt-2">{{ $products->count() }} items available</p>
    </div>

    <div class="flex gap-0 min-h-screen">

        {{-- Sidebar Filters --}}
        <aside class="w-64 flex-shrink-0 border-r border-gray-800 px-6 py-8 sticky top-16 h-fit">

            <form method="GET" action="{{ route('products.index') }}" id="filter-form">

                {{-- Search --}}
                <div class="mb-8">
                    <p class="text-[#00d4d4] uppercase tracking-widest text-xs font-black mb-4">Search</p>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Name or brand..."
                        class="bg-[#111] border border-gray-800 text-white text-sm rounded-sm px-3 py-2 w-full focus:outline-none focus:border-[#00d4d4] transition placeholder-gray-700">
                </div>

                {{-- Category --}}
                <div class="mb-8">
                    <p class="text-[#00d4d4] uppercase tracking-widest text-xs font-black mb-4">Category</p>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }}
                                class="accent-[#00d4d4]" onchange="this.form.submit()">
                            <span class="text-gray-400 text-sm group-hover:text-[#00d4d4] transition">All Categories</span>
                        </label>
                        @foreach($categories as $category)
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="category" value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'checked' : '' }}
                                    class="accent-[#00d4d4]" onchange="this.form.submit()">
                                <span class="text-gray-400 text-sm group-hover:text-[#00d4d4] transition">{{ $category->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Price --}}
                <div class="mb-8">
                    <p class="text-[#00d4d4] uppercase tracking-widest text-xs font-black mb-4">Price Range</p>
                    <div class="space-y-2">
                        @foreach([
                            ['label' => 'All Prices', 'value' => ''],
                            ['label' => 'Under $50', 'value' => '0-50'],
                            ['label' => '$50 – $100', 'value' => '50-100'],
                            ['label' => '$100 – $150', 'value' => '100-150'],
                            ['label' => 'Over $150', 'value' => '150+'],
                        ] as $range)
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="price" value="{{ $range['value'] }}"
                                    {{ request('price') == $range['value'] ? 'checked' : '' }}
                                    class="accent-[#00d4d4]" onchange="this.form.submit()">
                                <span class="text-gray-400 text-sm group-hover:text-[#00d4d4] transition">{{ $range['label'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Brand --}}
                @php $brands = $products->pluck('brand')->unique()->filter()->values(); @endphp
                @if($brands->count() > 0)
                    <div class="mb-8">
                        <p class="text-[#00d4d4] uppercase tracking-widest text-xs font-black mb-4">Brand</p>
                        <div class="space-y-2">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="brand" value="" {{ !request('brand') ? 'checked' : '' }}
                                    class="accent-[#00d4d4]" onchange="this.form.submit()">
                                <span class="text-gray-400 text-sm group-hover:text-[#00d4d4] transition">All Brands</span>
                            </label>
                            @foreach($brands as $brand)
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="brand" value="{{ $brand }}"
                                        {{ request('brand') == $brand ? 'checked' : '' }}
                                        class="accent-[#00d4d4]" onchange="this.form.submit()">
                                    <span class="text-gray-400 text-sm group-hover:text-[#00d4d4] transition">{{ $brand }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Sort --}}
                <div class="mb-8">
                    <p class="text-[#00d4d4] uppercase tracking-widest text-xs font-black mb-4">Sort By</p>
                    <select name="sort" onchange="this.form.submit()"
                        class="bg-[#111] border border-gray-800 text-white text-sm rounded-sm px-3 py-2 w-full focus:outline-none focus:border-[#00d4d4] transition">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A–Z</option>
                    </select>
                </div>

                @if(request('search') || request('category') || request('brand') || request('price') || request('sort'))
                    <a href="{{ route('products.index') }}"
                        class="block text-center border border-gray-700 text-gray-400 text-xs font-black px-4 py-2 rounded-sm tracking-widest hover:border-[#00d4d4] hover:text-[#00d4d4] transition uppercase">
                        Clear Filters
                    </a>
                @endif

            </form>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 px-8 py-8">

            {{-- Toolbar --}}
            <div class="flex items-center justify-between mb-8">
                <p class="text-gray-500 text-sm">
                    Showing <span class="text-white font-bold">{{ $products->count() }}</span> products
                    @if(request('brand')) for <span class="text-[#00d4d4] font-bold">{{ request('brand') }}</span>@endif
                </p>
                <div class="flex gap-2">
                    <button onclick="setView('grid')" id="grid-btn"
                        class="p-2 border border-[#00d4d4] rounded-sm text-[#00d4d4] bg-[#00d4d4]/10 hover:bg-[#00d4d4] hover:text-black transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 3h7v7H3zm11 0h7v7h-7zm-11 11h7v7H3zm11 0h7v7h-7z"/>
                        </svg>
                    </button>
                    <button onclick="setView('list')" id="list-btn"
                        class="p-2 border border-gray-700 rounded-sm text-gray-400 hover:border-[#00d4d4] hover:text-[#00d4d4] transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 5h18v2H3zm0 6h18v2H3zm0 6h18v2H3z"/>
                        </svg>
                    </button>
                </div>
            </div>

            @if($products->isEmpty())
                <div class="text-center py-32">
                    <div class="text-6xl mb-4">👟</div>
                    <p class="text-gray-500 text-lg font-bold uppercase tracking-widest">No products found</p>
                    <a href="{{ route('products.index') }}" class="text-[#00d4d4] text-sm underline mt-3 inline-block">Clear filters</a>
                </div>
            @else

                {{-- Grid View --}}
                <div id="grid-view" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                    @foreach($products as $product)
                        <a href="{{ route('products.show', $product->id) }}" class="group">
                            <div class="bg-[#111] rounded-2xl overflow-hidden border border-gray-800 hover:border-[#00d4d4] transition duration-300 hover:shadow-xl hover:shadow-[#00d4d4]/10">
                                <div class="bg-[#161616] h-52 flex items-center justify-center overflow-hidden relative">
                                    @if($product->image)
                                        <img src="/uploads/{{ $product->image }}" alt="{{ $product->name }}"
                                            class="h-full w-full object-cover group-hover:scale-110 transition duration-500">
                                    @else
                                        <div class="text-gray-700 text-5xl">👟</div>
                                    @endif
                                    @if($product->created_at->diffInDays() < 7)
                                        <span class="absolute top-3 left-3 bg-[#00d4d4] text-black text-[10px] font-black px-2 py-1 rounded-sm tracking-widest uppercase">New</span>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <p class="text-[10px] text-[#00d4d4] uppercase tracking-widest mb-1 font-bold">{{ $product->brand }}</p>
                                    <h3 class="font-bold text-white truncate text-sm">{{ $product->name }}</h3>
                                    <p class="text-xs text-gray-600 mt-1 uppercase tracking-widest">{{ $product->category?->name }}</p>
                                    <div class="flex items-center justify-between mt-4">
                                        <p class="font-black text-white text-lg">${{ number_format($product->price, 2) }}</p>
                                        <span class="text-[10px] text-[#00d4d4] border border-[#00d4d4] px-3 py-1 rounded-sm font-black tracking-widest group-hover:bg-[#00d4d4] group-hover:text-black transition uppercase">
                                            View
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- List View --}}
                <div id="list-view" class="hidden space-y-4">
                    @foreach($products as $product)
                        <a href="{{ route('products.show', $product->id) }}" class="group block">
                            <div class="bg-[#111] rounded-2xl overflow-hidden border border-gray-800 hover:border-[#00d4d4] transition duration-300 flex items-center gap-6 p-4">
                                <div class="bg-[#161616] w-24 h-24 flex-shrink-0 rounded-xl overflow-hidden">
                                    @if($product->image)
                                        <img src="/uploads/{{ $product->image }}" alt="{{ $product->name }}"
                                            class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-700 text-2xl">👟</div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-[10px] text-[#00d4d4] uppercase tracking-widest font-bold mb-1">{{ $product->brand }}</p>
                                    <h3 class="font-bold text-white text-base">{{ $product->name }}</h3>
                                    <p class="text-xs text-gray-600 uppercase tracking-widest mt-1">{{ $product->category?->name }}</p>
                                    <p class="text-gray-500 text-sm mt-2 line-clamp-1">{{ $product->description }}</p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="font-black text-white text-xl">${{ number_format($product->price, 2) }}</p>
                                    <span class="text-[10px] text-[#00d4d4] border border-[#00d4d4] px-3 py-1 rounded-sm font-black tracking-widest group-hover:bg-[#00d4d4] group-hover:text-black transition uppercase mt-2 inline-block">
                                        View
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

            @endif
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function setView(view) {
        const gridView = document.getElementById('grid-view');
        const listView = document.getElementById('list-view');
        const gridBtn = document.getElementById('grid-btn');
        const listBtn = document.getElementById('list-btn');

        if (view === 'grid') {
            gridView.classList.remove('hidden');
            listView.classList.add('hidden');
            gridBtn.classList.add('bg-[#00d4d4]', 'text-black', 'border-[#00d4d4]');
            gridBtn.classList.remove('border-gray-700', 'text-gray-400');
            listBtn.classList.remove('bg-[#00d4d4]', 'text-black');
            listBtn.classList.add('border-gray-700', 'text-gray-400');
        } else {
            listView.classList.remove('hidden');
            gridView.classList.add('hidden');
            listBtn.classList.add('bg-[#00d4d4]', 'text-black', 'border-[#00d4d4]');
            listBtn.classList.remove('border-gray-700', 'text-gray-400');
            gridBtn.classList.remove('bg-[#00d4d4]', 'text-black');
            gridBtn.classList.add('border-gray-700', 'text-gray-400');
        }
    }
</script>
@endsection