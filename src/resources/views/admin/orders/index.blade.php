@extends('layouts.app')
@section('title', 'Manage Orders')

@section('content')
<div class="bg-[#0a0a0a] min-h-screen text-white">
    <div class="border-b border-gray-800 px-12 py-10">
        <p class="text-[#00d4d4] uppercase tracking-widest text-sm mb-2">Admin</p>
        <h1 class="text-4xl font-black">MANAGE ORDERS</h1>
        <p class="text-gray-500 mt-1">{{ $orders->count() }} orders total</p>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-12">
        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filter by status --}}
        <div class="flex gap-2 mb-6 flex-wrap">
            @foreach(['all' => 'All', 'pending' => '⏳ Pending', 'confirmed' => '✅ Confirmed', 'delivered' => '🚚 Delivered', 'cancelled' => '❌ Cancelled'] as $value => $label)
                <a href="{{ route('admin.orders.index', ['status' => $value == 'all' ? '' : $value]) }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium border transition
                    {{ request('status', 'all') == $value || ($value == 'all' && !request('status'))
                        ? 'bg-[#00d4d4] text-black border-[#00d4d4]'
                        : 'border-gray-700 text-gray-400 hover:border-[#00d4d4] hover:text-[#00d4d4]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if($orders->isEmpty())
            <div class="bg-[#111] border border-gray-800 rounded-xl p-12 text-center text-gray-500">
                <div class="text-4xl mb-4">📦</div>
                <p>No orders found.</p>
            </div>
        @else
            <div class="bg-[#111] border border-gray-800 rounded-xl overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="border-b border-gray-800 bg-[#0a0a0a]">
                        <tr>
                            <th class="text-left px-6 py-4 font-medium text-gray-400">Order</th>
                            <th class="text-left px-6 py-4 font-medium text-gray-400">Customer</th>
                            <th class="text-left px-6 py-4 font-medium text-gray-400">Phone</th>
                            <th class="text-left px-6 py-4 font-medium text-gray-400">Amount</th>
                            <th class="text-left px-6 py-4 font-medium text-gray-400">Status</th>
                            <th class="text-left px-6 py-4 font-medium text-gray-400">Date</th>
                            <th class="text-left px-6 py-4 font-medium text-gray-400">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @foreach($orders as $order)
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
                                <td class="px-6 py-4 text-gray-400">{{ $order->phone }}</td>
                                <td class="px-6 py-4 text-white font-bold">${{ number_format($order->total_amount, 2) }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColor }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                        class="text-[#00d4d4] hover:underline text-sm border border-[#00d4d4]/30 px-3 py-1 rounded hover:border-[#00d4d4]">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection