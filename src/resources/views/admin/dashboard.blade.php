@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="bg-[#0a0a0a] min-h-screen text-white">
    <div class="border-b border-gray-800 px-12 py-10">
        <p class="text-[#00d4d4] uppercase tracking-widest text-sm mb-2">Admin</p>
        <h1 class="text-4xl font-black">DASHBOARD</h1>
        <p class="text-gray-500 mt-2">Welcome back, {{ auth()->user()->name }}</p>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-12">
        {{-- Stat Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-12">
            <a href="{{ route('admin.products.index') }}"
                class="bg-[#111] border border-gray-800 rounded-xl p-6 hover:border-[#00d4d4] transition group">
                <div class="text-3xl mb-3">👟</div>
                <p class="text-sm text-gray-500 mb-1">Products</p>
                <p class="text-3xl font-black group-hover:text-[#00d4d4] transition">{{ $stats['products'] }}</p>
            </a>
            <a href="{{ route('admin.orders.index') }}"
                class="bg-[#111] border border-gray-800 rounded-xl p-6 hover:border-[#00d4d4] transition group">
                <div class="text-3xl mb-3">📦</div>
                <p class="text-sm text-gray-500 mb-1">Orders</p>
                <p class="text-3xl font-black group-hover:text-[#00d4d4] transition">{{ $stats['orders'] }}</p>
            </a>
            <a href="{{ route('admin.products.index') }}"
                class="bg-[#111] border border-gray-800 rounded-xl p-6 hover:border-[#00d4d4] transition group">
                <div class="text-3xl mb-3">🏷️</div>
                <p class="text-sm text-gray-500 mb-1">Categories</p>
                <p class="text-3xl font-black group-hover:text-[#00d4d4] transition">{{ $stats['categories'] }}</p>
            </a>
            <div class="bg-[#111] border border-gray-800 rounded-xl p-6">
                <div class="text-3xl mb-3">👤</div>
                <p class="text-sm text-gray-500 mb-1">Users</p>
                <p class="text-3xl font-black">{{ $stats['users'] }}</p>
            </div>
            <div class="bg-[#111] border border-[#00d4d4]/30 rounded-xl p-6">
                <div class="text-3xl mb-3">💰</div>
                <p class="text-sm text-gray-500 mb-1">Revenue</p>
                <p class="text-2xl font-black text-[#00d4d4]">${{ number_format($stats['revenue'], 2) }}</p>
            </div>
        </div>

        {{-- Order Status Summary --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-12">
            @php
                $statusStats = [
                    'pending' => ['color' => 'yellow', 'icon' => '⏳', 'count' => $recentOrders->where('status', 'pending')->count()],
                    'confirmed' => ['color' => 'blue', 'icon' => '✅', 'count' => $recentOrders->where('status', 'confirmed')->count()],
                    'delivered' => ['color' => 'green', 'icon' => '🚚', 'count' => $recentOrders->where('status', 'delivered')->count()],
                    'cancelled' => ['color' => 'red', 'icon' => '❌', 'count' => $recentOrders->where('status', 'cancelled')->count()],
                ];
            @endphp
            @foreach($statusStats as $status => $data)
                <div class="bg-[#111] border border-gray-800 rounded-xl p-4 text-center">
                    <div class="text-2xl mb-2">{{ $data['icon'] }}</div>
                    <p class="text-2xl font-black text-{{ $data['color'] }}-400">{{ $data['count'] }}</p>
                    <p class="text-gray-500 text-xs uppercase mt-1">{{ $status }}</p>
                </div>
            @endforeach
        </div>

        {{-- Quick Actions --}}
        <div class="flex gap-4 mb-12 flex-wrap">
            <a href="{{ route('admin.products.create') }}"
                class="bg-[#00d4d4] text-black px-6 py-3 rounded-lg font-bold hover:opacity-90 transition">
                + Add Product
            </a>
            <a href="{{ route('admin.products.index') }}"
                class="border border-[#00d4d4] text-[#00d4d4] px-6 py-3 rounded-lg font-bold hover:bg-[#00d4d4] hover:text-black transition">
                Manage Products
            </a>
            <a href="{{ route('admin.orders.index') }}"
                class="border border-gray-700 text-gray-400 px-6 py-3 rounded-lg font-bold hover:border-[#00d4d4] hover:text-[#00d4d4] transition">
                Manage Orders
            </a>
        </div>

        {{-- Recent Orders --}}
        <div>
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-[#00d4d4] text-sm hover:underline">View all →</a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="bg-[#111] border border-gray-800 rounded-xl p-12 text-center text-gray-500">
                    <div class="text-4xl mb-4">📦</div>
                    <p>No orders yet.</p>
                </div>
            @else
                <div class="bg-[#111] border border-gray-800 rounded-xl overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="border-b border-gray-800">
                            <tr>
                                <th class="text-left px-6 py-4 font-medium text-gray-400">Order</th>
                                <th class="text-left px-6 py-4 font-medium text-gray-400">Customer</th>
                                <th class="text-left px-6 py-4 font-medium text-gray-400">Amount</th>
                                <th class="text-left px-6 py-4 font-medium text-gray-400">Status</th>
                                <th class="text-left px-6 py-4 font-medium text-gray-400">Date</th>
                                <th class="text-left px-6 py-4 font-medium text-gray-400">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @foreach($recentOrders as $order)
                                @php
                                    $statusColor = [
                                        'pending' => 'bg-yellow-500/10 text-yellow-400',
                                        'confirmed' => 'bg-blue-500/10 text-blue-400',
                                        'delivered' => 'bg-green-500/10 text-green-400',
                                        'cancelled' => 'bg-red-500/10 text-red-400',
                                    ][$order->status] ?? '';
                                @endphp
                                <tr class="hover:bg-[#1a1a1a] transition">
                                    <td class="px-6 py-4 font-bold text-[#00d4d4]">#{{ $order->id }}</td>
                                    <td class="px-6 py-4 text-white">{{ $order->customer_name }}</td>
                                    <td class="px-6 py-4 text-white font-bold">${{ number_format($order->total_amount, 2) }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColor }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                            class="text-[#00d4d4] hover:underline text-sm">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection