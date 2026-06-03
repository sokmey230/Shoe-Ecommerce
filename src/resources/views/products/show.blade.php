@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="bg-[#0a0a0a] min-h-screen text-white">
    <div class="max-w-7xl mx-auto px-6 py-12">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-xs text-gray-600 mb-10 uppercase tracking-widest">
            <a href="{{ route('home') }}" class="hover:text-[#00d4d4] transition">Home</a>
            <span>/</span>
            <a href="{{ route('products.index') }}" class="hover:text-[#00d4d4] transition">Products</a>
            <span>/</span>
            <span class="text-gray-400">{{ $product->name }}</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-16">

            {{-- Image Panel --}}
            <div class="space-y-4">
                <div class="bg-[#111] rounded-2xl h-[480px] flex items-center justify-center overflow-hidden border border-gray-800 relative group">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#00d4d4]/5 to-transparent"></div>
                    @if($product->image)
                        <img src="/uploads/{{ $product->image }}" alt="{{ $product->name }}"
                            class="h-full w-full object-cover group-hover:scale-105 transition duration-700" id="main-image">
                    @else
                        <div class="text-gray-700 text-8xl">👟</div>
                    @endif
                    @if($product->created_at->diffInDays() < 7)
                        <span class="absolute top-4 left-4 bg-[#00d4d4] text-black text-[10px] font-black px-3 py-1 rounded-sm tracking-widest uppercase">New Arrival</span>
                    @endif
                </div>

                {{-- Thumbnail Placeholders --}}
                <div class="flex gap-3">
                    @for($i = 0; $i < 4; $i++)
                        <div class="bg-[#111] border border-gray-800 rounded-xl h-20 flex-1 flex items-center justify-center overflow-hidden cursor-pointer hover:border-[#00d4d4] transition">
                            @if($product->image)
                                <img src="/uploads/{{ $product->image }}" alt="{{ $product->name }}" class="h-full w-full object-cover opacity-60 hover:opacity-100 transition">
                            @else
                                <div class="text-gray-700 text-xl">👟</div>
                            @endif
                        </div>
                    @endfor
                </div>
            </div>

            {{-- Product Info --}}
            <div>
                <p class="text-[#00d4d4] uppercase tracking-[0.3em] text-xs font-black mb-3">{{ $product->brand }}</p>
                <h1 class="text-4xl font-black uppercase leading-tight mb-2">{{ $product->name }}</h1>
                <p class="text-gray-600 text-xs uppercase tracking-widest mb-4">{{ $product->category?->name }}</p>

                {{-- Rating --}}
                <div class="flex items-center gap-3 mb-6">
                    <div class="flex gap-0.5 text-[#00d4d4] text-sm">★★★★★</div>
                    <span class="text-gray-500 text-xs">(4.8) · 128 reviews</span>
                    <span class="text-green-400 text-xs font-bold uppercase tracking-widest border border-green-400/30 px-2 py-0.5 rounded-sm">In Stock</span>
                </div>

                {{-- Price --}}
                <div class="flex items-end gap-4 mb-6 pb-6 border-b border-gray-800">
                    <p class="text-5xl font-black text-[#00d4d4]">${{ number_format($product->price, 2) }}</p>
                    <p class="text-gray-600 text-sm line-through mb-2">${{ number_format($product->price * 1.2, 2) }}</p>
                    <span class="bg-[#00d4d4]/10 text-[#00d4d4] text-xs font-black px-2 py-1 rounded-sm mb-2">20% OFF</span>
                </div>

                <p class="text-gray-400 text-sm leading-relaxed mb-8">{{ $product->description }}</p>

                @auth
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        {{-- Size Selection --}}
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-3">
                                <p class="text-xs font-black uppercase tracking-widest text-white">Select Size</p>
                                <button type="button" onclick="toggleSizeGuide()"
                                    class="text-[#00d4d4] text-xs font-bold hover:underline uppercase tracking-widest">
                                    Size Guide →
                                </button>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($product->sizes as $size)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="size" value="{{ $size->size }}"
                                            class="hidden peer" {{ $size->stock == 0 ? 'disabled' : '' }}>
                                        <span class="px-4 py-2 border rounded-sm text-xs font-black tracking-widest transition block uppercase
                                            peer-checked:bg-[#00d4d4] peer-checked:text-black peer-checked:border-[#00d4d4]
                                            {{ $size->stock == 0
                                                ? 'opacity-30 cursor-not-allowed border-gray-800 text-gray-700'
                                                : 'border-gray-700 hover:border-[#00d4d4] text-white' }}">
                                            {{ $size->size }}
                                            @if($size->stock > 0 && $size->stock <= 3)
                                                <span class="text-red-400 text-[10px] block font-normal normal-case">Only {{ $size->stock }} left</span>
                                            @elseif($size->stock == 0)
                                                <span class="text-gray-700 text-[10px] block font-normal normal-case">Out</span>
                                            @endif
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Quantity --}}
                        <div class="mb-8">
                            <p class="text-xs font-black uppercase tracking-widest text-white mb-3">Quantity</p>
                            <div class="flex items-center gap-0 border border-gray-700 rounded-sm w-fit">
                                <button type="button" onclick="changeQty(-1)"
                                    class="w-10 h-10 flex items-center justify-center hover:bg-[#00d4d4] hover:text-black transition text-white text-lg font-black border-r border-gray-700">−</button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1"
                                    class="w-14 text-center bg-transparent border-none text-white text-sm font-bold focus:outline-none py-2">
                                <button type="button" onclick="changeQty(1)"
                                    class="w-10 h-10 flex items-center justify-center hover:bg-[#00d4d4] hover:text-black transition text-white text-lg font-black border-l border-gray-700">+</button>
                            </div>
                        </div>

                        <div class="flex gap-3 mb-6">
                            <button type="submit"
                                class="flex-1 bg-[#00d4d4] text-black py-4 rounded-sm font-black tracking-widest text-sm hover:opacity-90 transition uppercase">
                                Add To Cart
                            </button>
                            <a href="{{ route('cart.index') }}"
                                class="border border-gray-700 text-gray-400 px-6 py-4 rounded-sm font-black text-xs tracking-widest hover:border-[#00d4d4] hover:text-[#00d4d4] transition uppercase">
                                View Cart
                            </a>
                        </div>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="block w-full bg-[#00d4d4] text-black py-4 rounded-sm font-black tracking-widest text-sm hover:opacity-90 transition text-center uppercase mb-6">
                        Login To Buy
                    </a>
                @endauth

                {{-- Product Details --}}
                <div class="border border-gray-800 rounded-xl overflow-hidden">
                    <div class="px-4 py-3 bg-[#111] border-b border-gray-800">
                        <p class="text-xs font-black uppercase tracking-widest text-white">Product Details</p>
                    </div>
                    <div class="divide-y divide-gray-800">
                        @foreach([
                            ['Brand', $product->brand],
                            ['Category', $product->category?->name],
                            ['Availability', 'In Stock'],
                            ['Condition', 'Brand New'],
                        ] as $detail)
                            <div class="flex justify-between px-4 py-3">
                                <span class="text-gray-500 text-xs uppercase tracking-widest">{{ $detail[0] }}</span>
                                <span class="text-white text-xs font-bold uppercase tracking-widest">{{ $detail[1] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Trust Badges --}}
                <div class="flex gap-6 mt-6 pt-6 border-t border-gray-800">
                    @foreach(['🚚 Free Shipping', '↩️ Easy Returns', '🔒 Secure Payment'] as $badge)
                        <p class="text-gray-500 text-xs uppercase tracking-widest">{{ $badge }}</p>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Size Guide Modal --}}
        <div id="size-guide" class="hidden fixed inset-0 bg-black/90 z-50 flex items-center justify-center px-4">
            <div class="bg-[#111] border border-gray-800 rounded-2xl p-8 max-w-md w-full">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-black uppercase tracking-widest">Size Guide</h3>
                    <button onclick="toggleSizeGuide()" class="text-gray-500 hover:text-white text-2xl leading-none">×</button>
                </div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-800">
                            @foreach(['EU', 'US', 'UK', 'CM'] as $h)
                                <th class="text-left py-2 text-[#00d4d4] text-xs uppercase tracking-widest font-black">{{ $h }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @foreach([
                            ['38','6','5','24'],['39','7','6','24.5'],['40','7.5','6.5','25'],
                            ['41','8','7','25.5'],['42','9','8','26'],['43','10','9','27'],
                            ['44','11','10','28'],['45','12','11','29'],
                        ] as $row)
                            <tr class="hover:bg-[#1a1a1a] transition">
                                @foreach($row as $i => $val)
                                    <td class="py-2 text-xs {{ $i === 0 ? 'text-white font-bold' : 'text-gray-500' }}">{{ $val }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- You Might Also Like --}}
        @if($relatedProducts->count() > 0)
            <div class="mt-24">
                <div class="flex items-end justify-between mb-10">
                    <div>
                        <p class="text-[#00d4d4] uppercase tracking-widest text-xs mb-2 font-semibold">Recommendations</p>
                        <h2 class="text-3xl font-black uppercase">You Might Also Like</h2>
                    </div>
                    <a href="{{ route('products.index') }}" class="text-[#00d4d4] text-xs font-black hover:underline uppercase tracking-widest">View All →</a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                    @foreach($relatedProducts as $related)
                        <a href="{{ route('products.show', $related->id) }}" class="group">
                            <div class="bg-[#111] rounded-2xl overflow-hidden border border-gray-800 hover:border-[#00d4d4] transition duration-300 hover:shadow-xl hover:shadow-[#00d4d4]/10">
                                <div class="bg-[#161616] h-44 flex items-center justify-center overflow-hidden">
                                    @if($related->image)
                                        <img src="/uploads/{{ $related->image }}" alt="{{ $related->name }}"
                                            class="h-full w-full object-cover group-hover:scale-110 transition duration-500">
                                    @else
                                        <div class="text-gray-700 text-4xl">👟</div>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <p class="text-[10px] text-[#00d4d4] uppercase tracking-widest font-bold mb-1">{{ $related->brand }}</p>
                                    <h3 class="font-bold text-white text-sm truncate">{{ $related->name }}</h3>
                                    <div class="flex items-center justify-between mt-3">
                                        <p class="font-black text-white">${{ number_format($related->price, 2) }}</p>
                                        <span class="text-[10px] text-[#00d4d4] border border-[#00d4d4] px-2 py-1 rounded-sm font-black tracking-widest group-hover:bg-[#00d4d4] group-hover:text-black transition uppercase">View</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>

@endsection

@section('scripts')
<script>
    function changeQty(change) {
        const input = document.getElementById('quantity');
        input.value = Math.max(1, parseInt(input.value) + change);
    }

    function toggleSizeGuide() {
        document.getElementById('size-guide').classList.toggle('hidden');
    }
</script>
@endsection