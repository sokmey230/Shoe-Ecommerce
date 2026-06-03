<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;

class ProductWebController extends Controller
{
    public function index()
{
    $query = Product::with('category');

    if (request('search')) {
        $query->where(function($q) {
            $q->where('name', 'like', '%' . request('search') . '%')
              ->orWhere('brand', 'like', '%' . request('search') . '%');
        });
    }

    if (request('category')) {
        $query->where('category_id', request('category'));
    }

    if (request('brand')) {
        $query->where('brand', request('brand'));
    }

    if (request('price')) {
        $price = request('price');
        if ($price === '0-50') $query->whereBetween('price', [0, 50]);
        elseif ($price === '50-100') $query->whereBetween('price', [50, 100]);
        elseif ($price === '100-150') $query->whereBetween('price', [100, 150]);
        elseif ($price === '150+') $query->where('price', '>', 150);
    }

    switch (request('sort')) {
        case 'price_low': $query->orderBy('price', 'asc'); break;
        case 'price_high': $query->orderBy('price', 'desc'); break;
        case 'name': $query->orderBy('name', 'asc'); break;
        default: $query->orderBy('created_at', 'desc');
    }

    $products = $query->get();
    $categories = Category::all();
    return view('products.index', compact('products', 'categories'));
}

    public function show($id)
{
    $product = Product::with(['category', 'sizes'])->findOrFail($id);

    $relatedProducts = Product::with('category')
        ->where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->take(4)
        ->get();

    return view('products.show', compact('product', 'relatedProducts'));
}
}