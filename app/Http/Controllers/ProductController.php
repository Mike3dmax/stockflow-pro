<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use Illuminate\Support\Facades\DB;
use Milon\Barcode\Facades\DNS1DFacade;

class ProductController extends Controller
{
    public function index()
    {
        $products = DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name')
            ->orderBy('products.id', 'desc')
            ->get();
        $categories = DB::table('categories')->orderBy('name')->pluck('name', 'id');
        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = DB::table('categories')->pluck('name', 'id');
        return view('products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data['barcode'] = $data['barcode'] ?? 'SKU-' . strtoupper(\Illuminate\Support\Str::random(10));
        $data['current_stock'] = 0;

        DB::table('products')->insert($data);

        return response()->json(['success' => true, 'message' => 'Product created successfully.', 'redirect' => route('products.index')]);
    }

    public function show(int $id)
    {
        $product = DB::table('products')->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name')
            ->where('products.id', $id)
            ->first();
        abort_unless($product, 404);
        $stockHistories = DB::table('stock_history')
            ->leftJoin('users', 'stock_history.user_id', '=', 'users.id')
            ->select('stock_history.*', 'users.name as user_name')
            ->where('stock_history.product_id', $id)
            ->orderBy('stock_history.id', 'desc')
            ->get();
        $transactionItems = DB::table('transaction_items')
            ->leftJoin('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->select('transaction_items.*', 'transactions.reference_no', 'transactions.type', 'transactions.status')
            ->where('transaction_items.product_id', $id)
            ->get();
        return view('products.show', compact('product', 'stockHistories', 'transactionItems'));
    }

    public function edit(int $id)
    {
        $product = DB::table('products')->where('id', $id)->first();
        abort_unless($product, 404);
        $categories = DB::table('categories')->pluck('name', 'id');
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(StoreProductRequest $request, int $id)
    {
        DB::table('products')->where('id', $id)->update($request->validated());
        return response()->json(['success' => true, 'message' => 'Product updated successfully.', 'redirect' => route('products.index')]);
    }

    public function destroy(int $id)
    {
        DB::table('products')->where('id', $id)->delete();
        return response()->json(['success' => true, 'message' => 'Product deleted successfully.', 'redirect' => route('products.index')]);
    }

    public function stockHistory(int $id)
    {
        $product = DB::table('products')->where('id', $id)->first();
        abort_unless($product, 404);
        $history = DB::table('stock_history')
            ->leftJoin('users', 'stock_history.user_id', '=', 'users.id')
            ->select('stock_history.*', 'users.name as user_name')
            ->where('stock_history.product_id', $id)
            ->orderBy('stock_history.id', 'desc')
            ->get();
        return view('products.stock-history', compact('product', 'history'));
    }

    public function barcode(int $id)
    {
        $product = DB::table('products')->where('id', $id)->first();
        abort_unless($product, 404);
        $barcode = DNS1DFacade::getBarcodePNG($product->barcode ?? $product->sku, 'C128');
        return response($barcode)->header('Content-Type', 'image/png');
    }
}
