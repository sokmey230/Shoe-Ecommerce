@extends('layouts.app')
@section('title', 'My Orders')

@section('content')
<div class="bg-[#0a0a0a] min-h-screen text-white">
    <div class="border-b border-gray-800 px-12 py-10">
        <p class="text-[#00d4d4] uppercase tracking-widest text-sm mb-2">Account</p>
        <h1 class="text-4xl font-black">MY ORDERS</h1>
    </div>

    <div class="max-w-4xl mx-auto px-6 py-12">
        @if($orders->isEmpty())
            <div class="text-center py-20">
                <div class="text-8xl mb-6">📦</div>
                <h2 class="text-3xl font-black mb-4">No orders yet</h2>
                <p class="text-gray-500 mb-8">You haven't placed any orders yet.</p>
                <a href="{{ route('products.index') }}"
                    class="bg-[#00d4d4] text-black px-8 py-3 rounded-lg font-bold hover:opacity-90 transition">
                    SHOP NOW
                </a>
            </div>
        @else
            {{-- Stats --}}
            <div class="grid grid-cols-3 gap-4 mb-10">
                @php
                    $pending = $orders->where('status', 'pending')->count();
                    $delivered = $orders->where('status', 'delivered')->count();
                    $total = $orders->sum('total_amount');
                @endphp
                <div class="bg-[#111] border border-gray-800 rounded-xl p-4 text-center">
                    <p class="text-3xl font-black text-[#00d4d4]">{{ $orders->count() }}</p>
                    <p class="text-gray-500 text-sm mt-1">Total Orders</p>
                </div>
                <div class="bg-[#111] border border-gray-800 rounded-xl p-4 text-center">
                    <p class="text-3xl font-black text-yellow-400">{{ $pending }}</p>
                    <p class="text-gray-500 text-sm mt-1">Pending</p>
                </div>
                <div class="bg-[#111] border border-gray-800 rounded-xl p-4 text-center">
                    <p class="text-3xl font-black text-green-400">{{ $delivered }}</p>
                    <p class="text-gray-500 text-sm mt-1">Delivered</p>
                </div>
            </div>

            <h2 class="text-xl font-bold mb-6">Order History</h2>
            <div class="space-y-4">
                @foreach($orders as $order)
                    @php
                        $statusColor = [
                            'pending' => 'bg-yellow-500/10 text-yellow-400 border border-yellow-500/20',
                            'confirmed' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                            'delivered' => 'bg-green-500/10 text-green-400 border border-green-500/20',
                            'cancelled' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                        ][$order->status] ?? '';
                        $statusIcon = [
                            'pending' => '⏳',
                            'confirmed' => '✅',
                            'delivered' => '📦',
                            'cancelled' => '❌',
                        ][$order->status] ?? '';
                    @endphp
                    <a href="{{ route('orders.show', $order->id) }}"
                        class="block bg-[#111] border border-gray-800 rounded-xl p-5 hover:border-[#00d4d4] transition group">
                        <div class="flex justify-between items-start">
                            <div class="flex items-start gap-4">
                                <div class="text-3xl">{{ $statusIcon }}</div>
                                <div>
                                    <p class="font-bold text-[#00d4d4] text-lg">Order #{{ $order->id }}</p>
                                    <p class="text-sm text-gray-500 mt-1">{{ $order->created_at->format('M d, Y · H:i') }}</p>
                                    <p class="text-sm text-gray-400 mt-1 truncate max-w-xs">📍 {{ $order->address }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-black text-white text-xl">${{ number_format($order->total_amount, 2) }}</p>
                                <span class="text-xs px-3 py-1 rounded-full font-medium mt-2 inline-block {{ $statusColor }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                                <p class="text-[#00d4d4] text-sm mt-2 group-hover:underline">View Details →</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection