<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products' => Product::count(),
            'orders' => Order::count(),
            'categories' => Category::count(),
            'revenue' => Order::sum('total_amount'),
            'users' => User::count(),
        ];
        $recentOrders = Order::with('user')->orderBy('created_at', 'desc')->take(5)->get();
        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}