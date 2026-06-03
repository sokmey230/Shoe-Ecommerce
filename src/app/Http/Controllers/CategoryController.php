<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();
        return response()->json($categories);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories',
        ]);

        $category = Category::create($request->only('name', 'description'));
        return response()->json(['message' => 'Category created', 'id' => $category->id], 201);
    }

    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $category->update($request->only('name', 'description'));
        return response()->json(['message' => 'Category updated']);
    }

    public function destroy($id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        if ($category->products()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete category with existing products.'
            ], 400);
        }

        $category->delete();
        return response()->json(['message' => 'Category deleted']);
    }
}