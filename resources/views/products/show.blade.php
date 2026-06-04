@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900">{{ $product->name }}</h2>
                <p class="text-sm text-slate-500">SKU: <span class="font-mono">{{ $product->sku }}</span></p>
            </div>
            <span class="px-3 py-1 text-sm font-medium rounded-full {{ \App\Models\Product::isLowStock($product->current_stock, $product->reorder_level) ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                {{ \App\Models\Product::isLowStock($product->current_stock, $product->reorder_level) ? 'Low Stock' : 'In Stock' }}
            </span>
        </div>
        <div class="grid sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-slate-50 rounded-lg p-3"><span class="text-xs text-slate-500">Category</span><p class="font-semibold text-slate-800">{{ $product->category_name ?? '—' }}</p></div>
            <div class="bg-slate-50 rounded-lg p-3"><span class="text-xs text-slate-500">Current Stock</span><p class="font-semibold text-slate-800">{{ $product->current_stock }} {{ $product->unit }}</p></div>
            <div class="bg-slate-50 rounded-lg p-3"><span class="text-xs text-slate-500">Price</span><p class="font-semibold text-slate-800">${{ number_format($product->price, 2) }}</p></div>
            <div class="bg-slate-50 rounded-lg p-3"><span class="text-xs text-slate-500">Reorder Level</span><p class="font-semibold text-slate-800">{{ $product->reorder_level }}</p></div>
            <div class="bg-slate-50 rounded-lg p-3"><span class="text-xs text-slate-500">Barcode</span><p class="font-mono text-sm">{{ $product->barcode ?? '—' }}</p></div>
            <div class="bg-slate-50 rounded-lg p-3"><span class="text-xs text-slate-500">Unit</span><p class="font-semibold text-slate-800">{{ $product->unit }}</p></div>
        </div>
        @if($product->description)
        <div class="mb-6"><h4 class="text-sm font-semibold text-slate-700 mb-1">Description</h4><p class="text-sm text-slate-500">{{ $product->description }}</p></div>
        @endif
        <div class="flex items-center gap-3">
            <a href="{{ route('products.edit', $product->id) }}" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-lg">Edit</a>
            <a href="{{ route('products.stock-history', $product->id) }}" class="px-4 py-2 bg-cyan-500 hover:bg-cyan-600 text-white text-sm font-medium rounded-lg">Stock History</a>
            <a href="{{ route('products.index') }}" class="px-4 py-2 text-sm text-slate-600 hover:text-slate-800">Back</a>
        </div>
    </div>
</div>
@endsection
