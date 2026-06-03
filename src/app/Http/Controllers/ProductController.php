<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'brand' => $p->brand,
                    'description' => $p->description,
                    'price' => $p->price,
                    'image' => $p->image,
                    'category_id' => $p->category_id,
                    'category_name' => $p->category?->name,
                    'created_at' => $p->created_at,
                ];
            });

        return response()->json($products);
    }

    public function show($id)
    {
        $product = Product::with(['category', 'sizes'])->find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'brand' => $product->brand,
            'description' => $product->description,
            'price' => $product->price,
            'image' => $product->image,
            'category_id' => $product->category_id,
            'category_name' => $product->category?->name,
            'sizes' => $product->sizes,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'price' => 'required|numeric',
        ]);

        return DB::transaction(function () use ($request) {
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
                $sizes = is_string($request->sizes) ? json_decode($request->sizes, true) : $request->sizes;
                foreach ($sizes as $s) {
                    ProductSize::create([
                        'product_id' => $product->id,
                        'size' => $s['size'],
                        'stock' => $s['stock'],
                    ]);
                }
            }

            return response()->json(['message' => 'Product created', 'id' => $product->id], 201);
        });
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return DB::transaction(function () use ($request, $product) {
            $data = $request->only('name', 'brand', 'description', 'price', 'category_id');

            if ($request->hasFile('image')) {
                $image = time() . '-' . $request->file('image')->getClientOriginalName();
                $request->file('image')->move(public_path('uploads'), $image);
                $data['image'] = $image;
            }

            $product->update($data);

            if ($request->sizes) {
                $sizes = is_string($request->sizes) ? json_decode($request->sizes, true) : $request->sizes;
                $product->sizes()->delete();
                foreach ($sizes as $s) {
                    ProductSize::create([
                        'product_id' => $product->id,
                        'size' => $s['size'],
                        'stock' => $s['stock'],
                    ]);
                }
            }

            return response()->json(['message' => 'Product updated']);
        });
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $product->sizes()->delete();
        $product->delete();

        return response()->json(['message' => 'Product deleted']);
    }
}