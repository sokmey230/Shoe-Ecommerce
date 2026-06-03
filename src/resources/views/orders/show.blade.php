@extends('layouts.app')
@section('title', 'Order Detail')

@section('content')
<div class="bg-[#0a0a0a] min-h-screen text-white">
    <div class="border-b border-gray-800 px-12 py-10">
        <p class="text-[#00d4d4] uppercase tracking-widest text-sm mb-2">Account</p>
        <h1 class="text-4xl font-black">ORDER #{{ $order->id }}</h1>
    </div>

    <div class="max-w-3xl mx-auto px-6 py-12">
        <a href="{{ route('orders.index') }}" class="text-[#00d4d4] text-sm hover:underline mb-8 inline-block">
            ← Back to Orders
        </a>

        @php
            $statusColor = [
                'pending' => 'bg-yellow-500/10 text-yellow-400 border border-yellow-500/20',
                'confirmed' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                'delivered' => 'bg-green-500/10 text-green-400 border border-green-500/20',
                'cancelled' => 'bg-red-500/10 text-red-400 border border-red-500/20',
            ][$order->status] ?? '';
        @endphp

        <div class="bg-[#111] border border-gray-800 rounded-xl p-6 mb-6">

            {{-- Header --}}
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-xl font-black text-[#00d4d4]">Order #{{ $order->id }}</h2>
                    <p class="text-gray-500 text-sm mt-1">{{ $order->created_at->format('M d, Y') }}</p>
                </div>
                <span class="text-xs px-3 py-1 rounded-full font-medium {{ $statusColor }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            {{-- Status Timeline --}}
            <div class="bg-[#1a1a1a] rounded-xl p-6 mb-6">
                <p class="text-sm font-medium text-gray-400 mb-4">Order Progress</p>
                <div class="flex justify-between items-center">
                    @php
                        $steps = ['pending' => '⏳', 'confirmed' => '✅', 'delivered' => '🚚'];
                        $statuses = array_keys($steps);
                        $currentIndex = array_search($order->status, $statuses) ?? 0;
                    @endphp
                    @foreach($steps as $s => $icon)
                        @php
                            $stepIndex = array_search($s, $statuses);
                            $isActive = $order->status !== 'cancelled' && $currentIndex >= $stepIndex;
                            $isCurrent = $order->status === $s;
                        @endphp
                        <div class="flex flex-col items-center gap-2">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-lg
                                {{ $isActive ? 'bg-[#00d4d4] text-black' : 'bg-gray-800 text-gray-600' }}">
                                {{ $icon }}
                            </div>
                            <span class="text-xs capitalize {{ $isCurrent ? 'text-[#00d4d4] font-bold' : 'text-gray-600' }}">
                                {{ $s }}
                            </span>
                        </div>
                    @endforeach
                </div>
                @if($order->status === 'cancelled')
                    <p class="text-red-400 text-sm mt-4 text-center font-medium">This order has been cancelled</p>
                @endif
            </div>

            {{-- Shipping Info --}}
            <div class="bg-[#1a1a1a] rounded-lg p-4 mb-6">
                <p class="text-sm font-medium text-gray-400 mb-3">Shipping Information</p>
                <p class="text-white font-medium">{{ $order->customer_name }}</p>
                <p class="text-gray-400 text-sm">{{ $order->phone }}</p>
                <p class="text-gray-400 text-sm">{{ $order->address }}</p>
            </div>

            {{-- Items --}}
            <div class="border-t border-gray-800 pt-4 mb-6">
                <p class="font-medium text-gray-400 mb-3">Items Ordered</p>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                        <div class="flex justify-between items-center text-sm bg-[#1a1a1a] rounded-lg p-3">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-[#222] rounded-lg flex items-center justify-center overflow-hidden">
                                    @if($item->product?->image)
                                        <img src="/uploads/{{ $item->product->image }}" alt="{{ $item->product->name }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <span class="text-gray-600 text-xl">👟</span>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-medium text-white">{{ $item->product?->name }}</p>
                                    <p class="text-gray-500 text-xs">Size: {{ $item->size }} × {{ $item->quantity }}</p>
                                </div>
                            </div>
                            <p class="font-bold text-white">${{ number_format($item->price * $item->quantity, 2) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Total --}}
            <div class="border-t border-gray-800 pt-4 flex justify-between items-center">
                <span class="font-medium text-gray-400">Total Paid</span>
                <span class="font-black text-2xl text-[#00d4d4]">${{ number_format($order->total_amount, 2) }}</span>
            </div>

        </div>

        {{-- Actions --}}
        <div class="flex gap-4">
            <a href="{{ route('products.index') }}"
                class="flex-1 bg-[#00d4d4] text-black py-3 rounded-lg font-bold hover:opacity-90 transition text-center">
                SHOP AGAIN
            </a>
        </div>

    </div>
</div>
@endsection