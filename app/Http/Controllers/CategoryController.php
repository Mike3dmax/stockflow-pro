<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = DB::table('categories')
            ->select('categories.*', DB::raw('(SELECT COUNT(*) FROM products WHERE products.category_id = categories.id) as products_count'))
            ->orderBy('categories.id', 'desc')
            ->get();
        return view('categories.index', compact('categories'));
    }

    public function show(int $id)
    {
        $category = DB::table('categories')->where('id', $id)->first();
        abort_unless($category, 404);
        $products = DB::table('products')
            ->where('category_id', $id)
            ->select('id', 'name', 'sku', 'price', 'current_stock')
            ->get();
        return view('categories.show', compact('category', 'products'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
        ]);

        DB::table('categories')->insert($validated);
        return response()->json(['success' => true, 'message' => 'Category created.', 'redirect' => route('categories.index')]);
    }

    public function edit(int $id)
    {
        $category = DB::table('categories')->where('id', $id)->first();
        abort_unless($category, 404);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string',
        ]);

        DB::table('categories')->where('id', $id)->update($validated);
        return response()->json(['success' => true, 'message' => 'Category updated.', 'redirect' => route('categories.index')]);
    }

    public function destroy(int $id)
    {
        if (DB::table('products')->where('category_id', $id)->count() > 0) {
            return response()->json(['success' => false, 'message' => 'Cannot delete category with associated products.'], 422);
        }
        DB::table('categories')->where('id', $id)->delete();
        return response()->json(['success' => true, 'message' => 'Category deleted.', 'redirect' => route('categories.index')]);
    }
}
