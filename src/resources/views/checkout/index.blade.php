@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="bg-[#0a0a0a] min-h-screen text-white">

    {{-- Header --}}
    <div class="border-b border-gray-800 px-12 py-12 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-[#00d4d4] opacity-5 rounded-full blur-3xl"></div>
        <p class="text-[#00d4d4] uppercase tracking-[0.3em] text-xs mb-3 font-semibold">Step 2 of 3</p>
        <h1 class="text-5xl font-black uppercase">Checkout</h1>

        {{-- Progress --}}
        <div class="flex items-center gap-3 mt-6 max-w-sm">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-sm bg-green-500 flex items-center justify-center text-white text-xs font-black">✓</div>
                <span class="text-green-400 text-xs font-black uppercase tracking-widest">Cart</span>
            </div>
            <div class="flex-1 h-px bg-[#00d4d4]"></div>
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-sm bg-[#00d4d4] flex items-center justify-center text-black text-xs font-black">2</div>
                <span class="text-[#00d4d4] text-xs font-black uppercase tracking-widest">Shipping</span>
            </div>
            <div class="flex-1 h-px bg-gray-800"></div>
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-sm border border-gray-700 flex items-center justify-center text-gray-600 text-xs font-black">3</div>
                <span class="text-gray-600 text-xs font-black uppercase tracking-widest">Confirm</span>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">

            {{-- Form --}}
            <div class="lg:col-span-3">
                <p class="text-xs text-[#00d4d4] uppercase tracking-widest font-black mb-6">Shipping Information</p>

                @if($errors->any())
                    <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-sm mb-6 text-xs uppercase tracking-widest">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('checkout.store') }}" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Full Name</label>
                            <input type="text" name="customer_name" value="{{ auth()->user()->name }}" required
                                class="w-full bg-[#111] border border-gray-800 text-white rounded-sm px-4 py-3 text-sm focus:outline-none focus:border-[#00d4d4] transition placeholder-gray-700">
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Email</label>
                            <input type="email" value="{{ auth()->user()->email }}" disabled
                                class="w-full bg-[#0a0a0a] border border-gray-800 text-gray-600 rounded-sm px-4 py-3 text-sm cursor-not-allowed">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required
                            class="w-full bg-[#111] border border-gray-800 text-white rounded-sm px-4 py-3 text-sm focus:outline-none focus:border-[#00d4d4] transition placeholder-gray-700"
                            placeholder="+1 234 567 8900">
                    </div>

                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Delivery Address</label>
                        <textarea name="address" required rows="3"
                            class="w-full bg-[#111] border border-gray-800 text-white rounded-sm px-4 py-3 text-sm focus:outline-none focus:border-[#00d4d4] transition placeholder-gray-700 resize-none"
                            placeholder="Street address, city, country">{{ old('address') }}</textarea>
                    </div>

                    {{-- Payment Method --}}
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-4">Payment Method</label>
                        <div class="space-y-3">
                            <label class="flex items-center gap-4 bg-[#111] border border-gray-800 rounded-xl p-4 cursor-pointer hover:border-[#00d4d4] transition has-[:checked]:border-[#00d4d4] has-[:checked]:bg-[#00d4d4]/5">
                                <input type="radio" name="payment" value="cod" checked class="accent-[#00d4d4]">
                                <div class="flex-1">
                                    <p class="font-black text-white text-sm uppercase tracking-widest">Cash on Delivery</p>
                                    <p class="text-xs text-gray-500 mt-0.5">Pay when you receive your order</p>
                                </div>
                                <span class="text-2xl">💵</span>
                            </label>
                            <label class="flex items-center gap-4 bg-[#111] border border-gray-800 rounded-xl p-4 cursor-pointer hover:border-[#00d4d4] transition has-[:checked]:border-[#00d4d4] has-[:checked]:bg-[#00d4d4]/5">
                                <input type="radio" name="payment" value="bank" class="accent-[#00d4d4]">
                                <div class="flex-1">
                                    <p class="font-black text-white text-sm uppercase tracking-widest">Bank Transfer</p>
                                    <p class="text-xs text-gray-500 mt-0.5">Transfer to our bank account</p>
                                </div>
                                <span class="text-2xl">🏦</span>
                            </label>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-[#00d4d4] text-black py-4 rounded-sm font-black tracking-widest text-sm hover:opacity-90 transition uppercase mt-4">
                        Place Order →
                    </button>

                    <div class="flex items-center justify-center gap-2 text-gray-600 text-xs uppercase tracking-widest">
                        <span>🔒</span>
                        <span>Your information is secure</span>
                    </div>
                </form>
            </div>

            {{-- Order Summary --}}
            <div class="lg:col-span-2">
                <p class="text-xs text-[#00d4d4] uppercase tracking-widest font-black mb-6">Order Summary</p>
                <div class="bg-[#111] border border-gray-800 rounded-2xl p-6 sticky top-24">

                    {{-- Items --}}
                    <div class="space-y-4 mb-6 pb-6 border-b border-gray-800">
                        @foreach($cart as $item)
                            <div class="flex items-center gap-3">
                                <div class="w-14 h-14 bg-[#161616] rounded-xl overflow-hidden flex-shrink-0 border border-gray-800">
                                    @if($item['image'])
                                        <img src="/uploads/{{ $item['image'] }}" alt="{{ $item['name'] }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-700 text-xl">👟</div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-black text-white text-xs uppercase truncate">{{ $item['name'] }}</p>
                                    <p class="text-[10px] text-gray-500 mt-0.5 uppercase tracking-widest">
                                        Size: <span class="text-[#00d4d4]">{{ $item['size'] }}</span>
                                        · Qty: <span class="text-[#00d4d4]">{{ $item['quantity'] }}</span>
                                    </p>
                                </div>
                                <p class="font-black text-white text-sm flex-shrink-0">${{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                            </div>
                        @endforeach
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
                        <div class="flex justify-between">
                            <span class="text-gray-500 text-xs uppercase tracking-widest">Tax (10%)</span>
                            <span class="text-white text-xs font-bold">${{ number_format($total * 0.1, 2) }}</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-6">
                        <span class="text-sm font-black uppercase tracking-widest">Total</span>
                        <span class="text-2xl font-black text-[#00d4d4]">
                            ${{ number_format($total + ($total >= 100 ? 0 : 10) + ($total * 0.1), 2) }}
                        </span>
                    </div>

                    {{-- Delivery Estimate --}}
                    <div class="bg-[#0a0a0a] border border-gray-800 rounded-xl p-4">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">🚚</span>
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest text-white">Estimated Delivery</p>
                                <p class="text-[10px] text-gray-500 mt-1 uppercase tracking-widest">
                                    {{ now()->addDays(3)->format('M d') }} – {{ now()->addDays(7)->format('M d, Y') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Trust --}}
                    <div class="flex items-center justify-center gap-6 mt-6 pt-6 border-t border-gray-800">
                        @foreach(['🔒 Secure', '✅ Authentic', '↩️ Returns'] as $badge)
                            <p class="text-gray-600 text-[10px] uppercase tracking-widest">{{ $badge }}</p>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection