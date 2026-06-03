@extends('layouts.app')
@section('title', 'Cart')

@section('content')
<div class="bg-[#0a0a0a] min-h-screen text-white">

    {{-- Header --}}
    <div class="border-b border-gray-800 px-12 py-12 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-[#00d4d4] opacity-5 rounded-full blur-3xl"></div>
        <p class="text-[#00d4d4] uppercase tracking-[0.3em] text-xs mb-3 font-semibold">Shopping</p>
        <h1 class="text-5xl font-black uppercase">Your Cart</h1>
        @if(!empty($cart))
            <p class="text-gray-500 text-sm mt-2">{{ count($cart) }} {{ count($cart) === 1 ? 'item' : 'items' }} in your cart</p>
        @endif
    </div>

    <div class="max-w-7xl mx-auto px-6 py-12">

        @if(empty($cart))
            <div class="text-center py-32">
                <div class="text-8xl mb-6">👟</div>
                <h2 class="text-3xl font-black uppercase tracking-widest mb-4">Your Cart Is Empty</h2>
                <p class="text-gray-500 text-sm mb-10 uppercase tracking-widest">Add some sneakers to get started.</p>
                <a href="{{ route('products.index') }}"
                    class="bg-[#00d4d4] text-black px-12 py-4 rounded-sm font-black tracking-widest text-sm hover:opacity-90 transition uppercase">
                    Shop Now →
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                {{-- Cart Items --}}
                <div class="lg:col-span-2 space-y-4">

                    {{-- Table Header --}}
                    <div class="hidden md:grid grid-cols-12 gap-4 px-4 pb-3 border-b border-gray-800">
                        <div class="col-span-6">
                            <p class="text-xs text-gray-600 uppercase tracking-widest font-bold">Product</p>
                        </div>
                        <div class="col-span-2 text-center">
                            <p class="text-xs text-gray-600 uppercase tracking-widest font-bold">Price</p>
                        </div>
                        <div class="col-span-2 text-center">
                            <p class="text-xs text-gray-600 uppercase tracking-widest font-bold">Qty</p>
                        </div>
                        <div class="col-span-2 text-right">
                            <p class="text-xs text-gray-600 uppercase tracking-widest font-bold">Subtotal</p>
                        </div>
                    </div>

                    @foreach($cart as $key => $item)
                        <div class="bg-[#111] border border-gray-800 rounded-2xl p-5 hover:border-gray-700 transition duration-300">
                            <div class="grid grid-cols-12 gap-4 items-center">

                                {{-- Product --}}
                                <div class="col-span-12 md:col-span-6 flex items-center gap-4">
                                    <div class="w-20 h-20 bg-[#161616] rounded-xl flex items-center justify-center overflow-hidden flex-shrink-0 border border-gray-800">
                                        @if($item['image'])
                                            <img src="/uploads/{{ $item['image'] }}" alt="{{ $item['name'] }}"
                                                class="w-full h-full object-cover">
                                        @else
                                            <span class="text-gray-700 text-2xl">👟</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] text-[#00d4d4] uppercase tracking-widest font-black mb-1">{{ $item['brand'] }}</p>
                                        <h3 class="font-black text-white text-sm uppercase leading-tight">{{ $item['name'] }}</h3>
                                        <p class="text-xs text-gray-500 mt-1 uppercase tracking-widest">
                                            Size: <span class="text-[#00d4d4] font-bold">{{ $item['size'] }}</span>
                                        </p>
                                    </div>
                                </div>

                                {{-- Price --}}
                                <div class="col-span-4 md:col-span-2 text-center">
                                    <p class="text-xs text-gray-600 uppercase tracking-widest md:hidden mb-1">Price</p>
                                    <p class="font-black text-white text-sm">${{ number_format($item['price'], 2) }}</p>
                                </div>

                                {{-- Quantity --}}
                                <div class="col-span-4 md:col-span-2 flex justify-center">
                                    <form action="{{ route('cart.update') }}" method="POST" class="flex items-center border border-gray-700 rounded-sm">
                                        @csrf
                                        <input type="hidden" name="key" value="{{ $key }}">
                                        <button type="submit" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}"
                                            class="w-8 h-8 flex items-center justify-center hover:bg-[#00d4d4] hover:text-black transition text-white font-black border-r border-gray-700 text-sm">−</button>
                                        <span class="w-8 text-center font-black text-white text-sm">{{ $item['quantity'] }}</span>
                                        <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}"
                                            class="w-8 h-8 flex items-center justify-center hover:bg-[#00d4d4] hover:text-black transition text-white font-black border-l border-gray-700 text-sm">+</button>
                                    </form>
                                </div>

                                {{-- Subtotal + Remove --}}
                                <div class="col-span-4 md:col-span-2 flex items-center justify-end gap-3">
                                    <div class="text-right">
                                        <p class="text-xs text-gray-600 uppercase tracking-widest md:hidden mb-1">Subtotal</p>
                                        <p class="font-black text-[#00d4d4] text-sm">${{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                                    </div>
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="key" value="{{ $key }}">
                                        <button type="submit"
                                            class="w-7 h-7 flex items-center justify-center text-gray-700 hover:text-red-400 transition text-xl leading-none">
                                            ×
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    @endforeach

                    <div class="flex items-center justify-between pt-4">
                        <a href="{{ route('products.index') }}"
                            class="text-[#00d4d4] text-xs font-black uppercase tracking-widest hover:underline">
                            ← Continue Shopping
                        </a>
                        <p class="text-gray-600 text-xs uppercase tracking-widest">{{ count($cart) }} items</p>
                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="lg:col-span-1">
                    <div class="bg-[#111] border border-gray-800 rounded-2xl p-6 sticky top-24">

                        <p class="text-xs text-[#00d4d4] uppercase tracking-widest font-black mb-6">Order Summary</p>

                        {{-- Items List --}}
                        <div class="space-y-3 mb-6 pb-6 border-b border-gray-800">
                            @foreach($cart as $item)
                                <div class="flex justify-between items-start gap-2">
                                    <span class="text-gray-400 text-xs leading-tight flex-1">
                                        {{ $item['name'] }}
                                        <span class="text-gray-600"> × {{ $item['quantity'] }}</span>
                                    </span>
                                    <span class="text-white text-xs font-bold flex-shrink-0">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                </div>
                            @endforeach
                        </div>

                        {{-- Promo Code --}}
                        <div class="mb-6 pb-6 border-b border-gray-800">
                            <p class="text-xs text-gray-500 uppercase tracking-widest font-bold mb-3">Promo Code</p>
                            <div class="flex gap-0">
                                <input type="text" placeholder="Enter code"
                                    class="flex-1 bg-[#0a0a0a] border border-gray-700 border-r-0 text-white rounded-l-sm px-3 py-2 text-xs focus:outline-none focus:border-[#00d4d4] transition placeholder-gray-700">
                                <button class="bg-gray-800 text-white px-4 py-2 rounded-r-sm text-xs font-black uppercase tracking-widest hover:bg-[#00d4d4] hover:text-black transition border border-gray-700">
                                    Apply
                                </button>
                            </div>
                        </div>

                        {{-- Totals --}}
                        <div class="space-y-3 mb-6 pb-6 border-b border-gray-800">
                            <div class="flex justify-between">
                                <span class="text-gray-500 text-xs uppercase tracking-widest">Subtotal</span>
                                <span class="text-white text-xs font-bold">${{ number_format($total, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500 text-xs uppercase tracking-widest">Shipping</span>
                                <span class="text-xs font-bold {{ $total >= 100 ? 'text-[#00d4d4]' : 'text-white' }}">
                                    {{ $total >= 100 ? 'Free' : '$10.00' }}
                                </span>
                            </div>
                            @if($total < 100)
                                <div class="bg-[#00d4d4]/5 border border-[#00d4d4]/20 rounded-sm px-3 py-2">
                                    <p class="text-[10px] text-[#00d4d4] uppercase tracking-widest">
                                        Add ${{ number_format(100 - $total, 2) }} more for free shipping
                                    </p>
                                </div>
                            @endif
                            <div class="flex justify-between">
                                <span class="text-gray-500 text-xs uppercase tracking-widest">Tax (10%)</span>
                                <span class="text-white text-xs font-bold">${{ number_format($total * 0.1, 2) }}</span>
                            </div>
                        </div>

                        {{-- Total --}}
                        <div class="flex justify-between items-center mb-6">
                            <span class="text-sm font-black uppercase tracking-widest">Total</span>
                            <span class="text-2xl font-black text-[#00d4d4]">
                                ${{ number_format($total + ($total >= 100 ? 0 : 10) + ($total * 0.1), 2) }}
                            </span>
                        </div>

                        <a href="{{ route('checkout.index') }}"
                            class="block w-full bg-[#00d4d4] text-black py-4 rounded-sm font-black tracking-widest text-sm hover:opacity-90 transition text-center uppercase">
                            Proceed To Checkout →
                        </a>

                        <div class="flex items-center justify-center gap-2 mt-4 text-gray-600 text-xs uppercase tracking-widest">
                            <span>🔒</span>
                            <span>Secure Checkout</span>
                        </div>
                    </div>
                </div>

            </div>
        @endif
    </div>
</div>
@endsection