<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('created_at', 'desc')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
        ]);

        DB::transaction(function () use ($request) {
            $image = null;
            if ($request->hasFile('image')) {
                $image = time() . '-' . $request->file('image')->getClientOriginalName();
                $request->file('image')->move(public_path('uploads'), $image);
            }

            $product = Product::create([
                'name' => $request->name,
                'brand' => $request->brand,
                'description' => $request->description,
                'price' => $request->price,
                'category_id' => $request->category_id,
                'image' => $image,
            ]);

            if ($request->sizes) {
                foreach (explode(',', $request->sizes) as $s) {
                    [$size, $stock] = explode(':', trim($s));
                    ProductSize::create([
                        'product_id' => $product->id,
                        'size' => $size,
                        'stock' => $stock,
                    ]);
                }
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Product created!');
    }

    public function edit($id)
    {
        $product = Product::with('sizes')->findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        DB::transaction(function () use ($request, $product) {
            $data = $request->only('name', 'brand', 'description', 'price', 'category_id');

            if ($request->hasFile('image')) {
                $image = time() . '-' . $request->file('image')->getClientOriginalName();
                $request->file('image')->move(public_path('uploads'), $image);
                $data['image'] = $image;
            }

            $product->update($data);

            if ($request->sizes) {
                $product->sizes()->delete();
                foreach (explode(',', $request->sizes) as $s) {
                    [$size, $stock] = explode(':', trim($s));
                    ProductSize::create([
                        'product_id' => $product->id,
                        'size' => $size,
                        'stock' => $stock,
                    ]);
                }
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Product updated!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->sizes()->delete();
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted!');
    }
}