@extends('layouts.app')
@section('title', 'Order #' . $order->id)

@section('content')
<div class="bg-[#0a0a0a] min-h-screen text-white">
    <div class="border-b border-gray-800 px-12 py-10">
        <p class="text-[#00d4d4] uppercase tracking-widest text-sm mb-2">Admin</p>
        <h1 class="text-4xl font-black">ORDER #{{ $order->id }}</h1>
    </div>

    <div class="max-w-5xl mx-auto px-6 py-12">
        <a href="{{ route('admin.orders.index') }}" class="text-[#00d4d4] text-sm hover:underline mb-8 inline-block">
            ← Back to Orders
        </a>

        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        @php
            $statusColor = [
                'pending' => 'bg-yellow-500/10 text-yellow-400 border border-yellow-500/20',
                'confirmed' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                'delivered' => 'bg-green-500/10 text-green-400 border border-green-500/20',
                'cancelled' => 'bg-red-500/10 text-red-400 border border-red-500/20',
            ][$order->status] ?? '';
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Order Detail --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Header --}}
                <div class="bg-[#111] border border-gray-800 rounded-xl p-6">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h2 class="font-black text-xl text-[#00d4d4]">Order #{{ $order->id }}</h2>
                            <p class="text-gray-500 text-sm mt-1">{{ $order->created_at->format('M d, Y · H:i') }}</p>
                        </div>
                        <span class="text-xs px-3 py-1 rounded-full font-medium {{ $statusColor }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    {{-- Status Timeline --}}
                    <div class="bg-[#1a1a1a] rounded-xl p-4 mb-6">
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
                            <p class="text-red-400 text-sm mt-4 text-center">This order has been cancelled</p>
                        @endif
                    </div>

                    {{-- Customer Info --}}
                    <div class="bg-[#1a1a1a] rounded-lg p-4 mb-4">
                        <p class="text-sm font-medium text-gray-400 mb-3">Customer Information</p>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-500 text-xs">Name</p>
                                <p class="text-white font-medium">{{ $order->customer_name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-xs">Email</p>
                                <p class="text-white">{{ $order->user?->email }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-xs">Phone</p>
                                <p class="text-white">{{ $order->phone }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-xs">Address</p>
                                <p class="text-white">{{ $order->address }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Items --}}
                <div class="bg-[#111] border border-gray-800 rounded-xl p-6">
                    <h3 class="font-bold text-lg mb-4">Items Ordered</h3>
                    <div class="space-y-3">
                        @foreach($order->items as $item)
                            <div class="flex justify-between items-center bg-[#1a1a1a] rounded-lg p-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 bg-[#222] rounded-lg overflow-hidden flex-shrink-0">
                                        @if($item->product?->image)
                                            <img src="/uploads/{{ $item->product->image }}"
                                                alt="{{ $item->product->name }}"
                                                class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-600 text-xl">👟</div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-medium text-white">{{ $item->product?->name }}</p>
                                        <p class="text-gray-500 text-sm">Size: {{ $item->size }}</p>
                                        <p class="text-gray-500 text-sm">Qty: {{ $item->quantity }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-gray-500 text-xs">${{ number_format($item->price, 2) }} each</p>
                                    <p class="font-black text-white text-lg">${{ number_format($item->price * $item->quantity, 2) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-gray-800 pt-4 mt-4">
                        <div class="flex justify-between items-center">
                            <span class="font-medium text-gray-400">Total Amount</span>
                            <span class="font-black text-2xl text-[#00d4d4]">${{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Update Status --}}
            <div class="lg:col-span-1">
                <div class="bg-[#111] border border-gray-800 rounded-xl p-6 sticky top-24">
                    <h3 class="text-xl font-bold mb-6">Update Status</h3>
                    <div class="space-y-3">
                        @foreach([
                            'pending' => ['label' => 'Pending', 'icon' => '⏳', 'color' => 'yellow'],
                            'confirmed' => ['label' => 'Confirmed', 'icon' => '✅', 'color' => 'blue'],
                            'delivered' => ['label' => 'Delivered', 'icon' => '🚚', 'color' => 'green'],
                            'cancelled' => ['label' => 'Cancelled', 'icon' => '❌', 'color' => 'red'],
                        ] as $status => $data)
                            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="{{ $status }}">
                                <button type="submit"
                                    class="w-full px-4 py-3 rounded-lg text-sm font-medium transition flex items-center gap-3
                                    {{ $order->status === $status
                                        ? 'bg-[#00d4d4] text-black cursor-not-allowed'
                                        : 'border border-gray-700 text-gray-400 hover:border-[#00d4d4] hover:text-[#00d4d4]' }}"
                                    {{ $order->status === $status ? 'disabled' : '' }}>
                                    <span>{{ $data['icon'] }}</span>
                                    <span>{{ $data['label'] }}</span>
                                    @if($order->status === $status)
                                        <span class="ml-auto text-xs">● Current</span>
                                    @endif
                                </button>
                            </form>
                        @endforeach
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-800">
                        <p class="text-xs text-gray-500 text-center">
                            Last updated: {{ $order->updated_at->format('M d, Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection