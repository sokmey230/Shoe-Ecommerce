@extends('layouts.app')
@section('title', 'Home')

@section('content')

{{-- Hero Section --}}
<section class="min-h-screen flex flex-col md:flex-row items-center px-6 md:px-16 pt-16 pb-12 relative overflow-hidden gap-8">
    <div class="absolute inset-0 bg-gradient-to-br from-[#0a0a0a] via-[#0d1a1a] to-[#0a0a0a]"></div>
    <div class="absolute top-1/3 right-1/4 w-[500px] h-[500px] bg-[#00d4d4] opacity-5 rounded-full blur-3xl"></div>

    <div class="flex-1 z-10 max-w-xl">
        <p class="text-[#00d4d4] uppercase tracking-[0.3em] text-xs mb-6 font-semibold">NEW COLLECTION 2026</p>
        <h1 class="text-7xl font-black leading-[0.9] mb-6 uppercase">
            NIKE<br>
            JORDAN<br>
            <span class="text-[#00d4d4]">ECLIPSE</span>
        </h1>
        <p class="text-gray-400 text-base mb-8 max-w-sm leading-relaxed">
            Step into the future with our latest collection. Engineered for performance, designed for style.
        </p>
        <div class="flex gap-4 flex-wrap mb-12">
            <a href="{{ route('products.index') }}"
                class="bg-[#00d4d4] text-black px-10 py-3 rounded-sm font-black tracking-widest text-sm hover:opacity-90 transition uppercase">
                Shop Now
            </a>
            <a href="{{ route('products.index') }}"
                class="border border-gray-700 text-gray-300 px-10 py-3 rounded-sm font-black tracking-widest text-sm hover:border-[#00d4d4] hover:text-[#00d4d4] transition uppercase">
                Explore
            </a>
        </div>

        {{-- Filter Tags --}}
        <div class="flex gap-6 flex-wrap">
            @foreach(['MODEL' => 'Sneakers', 'BRAND' => 'Nike', 'COLOR' => 'Multi', 'PRICE' => '$0-$200'] as $label => $value)
                <div class="border-l-2 border-[#00d4d4] pl-3">
                    <p class="text-[#00d4d4] text-[10px] uppercase tracking-widest font-bold">{{ $label }}</p>
                    <p class="text-white text-xs font-semibold">{{ $value }}</p>
                </div>
            @endforeach
            <a href="{{ route('products.index') }}"
                class="self-center bg-[#00d4d4] text-black text-xs font-black px-4 py-2 rounded-sm tracking-widest hover:opacity-90 transition uppercase ml-2">
                Shop Now →
            </a>
        </div>
    </div>

    <div class="flex-1 flex justify-center items-center z-10 relative">
        <div class="absolute w-[400px] h-[400px] bg-[#00d4d4] opacity-10 rounded-full blur-3xl"></div>
        <div class="absolute w-[300px] h-[300px] border border-[#00d4d4]/20 rounded-full"></div>
        <div class="absolute w-[400px] h-[400px] border border-[#00d4d4]/10 rounded-full"></div>
        <img src="/images/hero-shoe.png" alt="Hero Shoe"
            class="w-full max-w-md drop-shadow-2xl relative z-10 animate-float">
    </div>

    {{-- Stats --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex gap-12 z-10">
        @foreach(['500+' => 'Products', '50+' => 'Brands', '10K+' => 'Customers', '100%' => 'Authentic'] as $num => $label)
            <div class="text-center">
                <p class="text-2xl font-black text-[#00d4d4]">{{ $num }}</p>
                <p class="text-gray-500 text-xs uppercase tracking-widest">{{ $label }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Brand Strip --}}
<section class="border-y border-gray-800 py-6 px-12 bg-[#0d0d0d]">
    <div class="flex items-center justify-center gap-10 flex-wrap">
        <p class="text-gray-700 text-xs uppercase tracking-widest">Trusted Brands</p>
        @foreach(['NIKE', 'ADIDAS', 'PUMA', 'JORDAN', 'REEBOK', 'VANS', 'CONVERSE'] as $brand)
            <a href="{{ route('products.index', ['brand' => $brand]) }}"
                class="text-gray-600 font-black text-sm hover:text-[#00d4d4] transition tracking-[0.2em] uppercase">
                {{ $brand }}
            </a>
        @endforeach
    </div>
</section>

{{-- Category Cards --}}
<section class="px-12 py-20">
    <div class="flex items-end justify-between mb-10">
        <div>
            <p class="text-[#00d4d4] uppercase tracking-widest text-xs mb-2 font-semibold">Browse By</p>
            <h2 class="text-4xl font-black uppercase">Shop Categories</h2>
        </div>
        <a href="{{ route('products.index') }}" class="text-[#00d4d4] text-sm font-bold hover:underline uppercase tracking-widest">View All →</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach([
            ['label' => 'New Collection', 'sub' => 'Latest Arrivals', 'color' => 'from-[#00d4d4]/20 to-transparent', 'filter' => ''],
            ['label' => 'For Men', 'sub' => 'Performance & Style', 'color' => 'from-blue-500/10 to-transparent', 'filter' => ''],
            ['label' => 'For Women', 'sub' => 'Comfort & Fashion', 'color' => 'from-purple-500/10 to-transparent', 'filter' => ''],
        ] as $cat)
            <a href="{{ route('products.index', ['search' => $cat['label']]) }}"
                class="group relative bg-[#111] border border-gray-800 rounded-2xl overflow-hidden hover:border-[#00d4d4] transition duration-300 h-64 flex flex-col justify-end p-6">
                <div class="absolute inset-0 bg-gradient-to-t {{ $cat['color'] }} group-hover:opacity-150 transition"></div>
                <img src="/images/hero-shoe.png" alt="{{ $cat['label'] }}"
                    class="absolute right-0 top-1/2 -translate-y-1/2 w-48 opacity-60 group-hover:opacity-90 group-hover:scale-110 transition duration-500">
                <div class="relative z-10">
                    <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">{{ $cat['sub'] }}</p>
                    <h3 class="text-xl font-black text-white uppercase">{{ $cat['label'] }}</h3>
                    <span class="inline-block mt-3 text-xs border border-[#00d4d4] text-[#00d4d4] px-3 py-1 rounded-sm font-bold tracking-widest group-hover:bg-[#00d4d4] group-hover:text-black transition uppercase">
                        More →
                    </span>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- Featured Products --}}
<section class="px-12 py-20 bg-[#0d0d0d]">
    <div class="flex items-end justify-between mb-10">
        <div>
            <p class="text-[#00d4d4] uppercase tracking-widest text-xs mb-2 font-semibold">Handpicked</p>
            <h2 class="text-4xl font-black uppercase">Featured Products</h2>
        </div>
        <a href="{{ route('products.index') }}" class="text-[#00d4d4] text-sm font-bold hover:underline uppercase tracking-widest">View All →</a>
    </div>

    @if($products->isEmpty())
        <div class="text-center py-20 text-gray-500">
            No products yet.
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.products.create') }}" class="text-[#00d4d4] underline ml-2">Add products</a>
                @endif
            @endauth
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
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
                                <span class="absolute top-3 left-3 bg-[#00d4d4] text-black text-[10px] font-black px-2 py-1 rounded-sm tracking-widest uppercase">NEW</span>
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
    @endif
</section>

{{-- Promo Banner --}}
<section class="mx-12 my-20 rounded-2xl overflow-hidden relative">
    <div class="absolute inset-0 bg-gradient-to-r from-[#0a1a1a] via-[#0d2020] to-[#0a1a1a]"></div>
    <div class="absolute inset-0 border border-[#00d4d4]/20 rounded-2xl"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-[#00d4d4] opacity-5 rounded-full blur-3xl"></div>

    <div class="relative z-10 flex items-center justify-between px-16 py-14">
        <div>
            <p class="text-[#00d4d4] uppercase tracking-[0.3em] text-xs font-semibold mb-3">Limited Time Offer</p>
            <h2 class="text-6xl font-black uppercase leading-none mb-2">
                BLACK FRIDAY<br>
                <span class="text-[#00d4d4]">SALES</span>
            </h2>
            <p class="text-7xl font-black text-white/10 absolute -bottom-4 left-16 select-none">55%</p>
            <p class="text-gray-400 mt-4 mb-8 text-sm">Don't miss out — limited stock available.</p>
            <a href="{{ route('products.index') }}"
                class="bg-[#00d4d4] text-black px-10 py-3 rounded-sm font-black tracking-widest text-sm hover:opacity-90 transition uppercase inline-block">
                Shop Now →
            </a>
        </div>
        <div class="hidden md:flex flex-col items-center gap-2">
            <p class="text-[#00d4d4] text-8xl font-black">55%</p>
            <p class="text-gray-500 uppercase tracking-widest text-xs">Off Everything</p>
            <img src="/images/hero-shoe.png" alt="Sale" class="w-56 mt-4 hover:scale-105 transition duration-500 drop-shadow-2xl">
        </div>
    </div>
</section>

{{-- Customer Reviews --}}
<section class="px-12 py-20">
    <div class="flex items-end justify-between mb-10">
        <div>
            <p class="text-[#00d4d4] uppercase tracking-widest text-xs mb-2 font-semibold">Testimonials</p>
            <h2 class="text-4xl font-black uppercase">Customer Reviews</h2>
        </div>
        <button class="border border-[#00d4d4] text-[#00d4d4] text-xs font-black px-5 py-2 rounded-sm tracking-widest hover:bg-[#00d4d4] hover:text-black transition uppercase">
            Write A Review
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach([
            ['name' => 'Mike Jordan', 'review' => 'Amazing quality shoes! Fast delivery and great customer service. Will definitely order again.', 'rating' => 5],
            ['name' => 'Sarah K.', 'review' => 'Best sneaker store online. Huge selection and very competitive prices. Love the collection!', 'rating' => 5],
            ['name' => 'Lisa M.', 'review' => 'The shoes are even better in person. Premium quality and super fast shipping. 10/10!', 'rating' => 5],
        ] as $testimonial)
            <div class="bg-[#111] border border-gray-800 rounded-2xl p-6 hover:border-[#00d4d4]/50 transition duration-300">
                <div class="flex gap-1 mb-4">
                    @for($i = 0; $i < $testimonial['rating']; $i++)
                        <span class="text-[#00d4d4] text-sm">★</span>
                    @endfor
                </div>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">"{{ $testimonial['review'] }}"</p>
                <div class="flex items-center gap-3 border-t border-gray-800 pt-4">
                    <div class="w-8 h-8 bg-[#00d4d4]/20 rounded-full flex items-center justify-center text-[#00d4d4] font-black text-xs">
                        {{ strtoupper(substr($testimonial['name'], 0, 1)) }}
                    </div>
                    <p class="font-bold text-white text-sm">{{ $testimonial['name'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Features --}}
<section class="px-12 py-12 bg-[#0d0d0d] border-y border-gray-800">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @foreach([
            ['icon' => '🚚', 'title' => 'Free Shipping', 'sub' => 'On orders over $100'],
            ['icon' => '↩️', 'title' => 'Easy Returns', 'sub' => '30 day return policy'],
            ['icon' => '🔒', 'title' => 'Secure Payment', 'sub' => '100% secure transactions'],
            ['icon' => '✅', 'title' => '100% Authentic', 'sub' => 'Verified original products'],
        ] as $feature)
            <div class="flex items-center gap-4 p-4">
                <div class="text-3xl">{{ $feature['icon'] }}</div>
                <div>
                    <h3 class="font-black text-white text-sm uppercase tracking-wide">{{ $feature['title'] }}</h3>
                    <p class="text-gray-500 text-xs mt-1">{{ $feature['sub'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- About Banner --}}
<section class="px-12 py-24 flex items-center justify-between gap-12">
    <div class="max-w-lg">
        <p class="text-[#00d4d4] uppercase tracking-[0.3em] text-xs font-semibold mb-4">About SneakPeak</p>
        <h2 class="text-6xl font-black leading-tight uppercase mb-6">
            ELEVATE YOUR<br>
            LOOK WITH<br>
            <span class="text-[#00d4d4]">SHOES</span>
        </h2>
        <p class="text-gray-400 text-sm leading-relaxed mb-8">
            We bring you the finest collection of sneakers from top brands around the world.
            Quality, style, and comfort — all in one place.
        </p>
        <div class="flex gap-4 flex-wrap">
            <a href="{{ route('products.index') }}"
                class="bg-[#00d4d4] text-black px-10 py-3 rounded-sm font-black tracking-widest text-sm hover:opacity-90 transition uppercase">
                Shop Now
            </a>
            <a href="{{ route('products.index') }}"
                class="border border-gray-700 text-gray-300 px-10 py-3 rounded-sm font-black tracking-widest text-sm hover:border-[#00d4d4] hover:text-[#00d4d4] transition uppercase">
                Learn More
            </a>
        </div>
    </div>
    <div class="hidden md:block flex-1 flex justify-center relative">
        <div class="absolute w-80 h-80 bg-[#00d4d4] opacity-5 rounded-full blur-3xl left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2"></div>
        <img src="/images/hero-shoe.png" alt="About" class="w-96 drop-shadow-2xl hover:scale-105 transition duration-500 relative z-10">
    </div>
</section>

@endsection

@section('scripts')
<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    .animate-float { animation: float 3s ease-in-out infinite; }
</style>
@endsection