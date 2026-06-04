@extends('layouts.app')
@section('title', $category->name)
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-xl font-bold text-slate-900">{{ $category->name }}</h2>
        @if($category->description)
            <p class="text-sm text-slate-500 mt-2">{{ $category->description }}</p>
        @endif
        <div class="mt-4 mb-6">
            <div class="bg-slate-50 rounded-lg p-3 inline-block"><span class="text-xs text-slate-500">Products</span><p class="font-semibold">{{ count($products) }}</p></div>
        </div>
        @if(count($products))
        <h3 class="text-sm font-semibold text-slate-700 mb-3">Products in this Category</h3>
        <table class="data-table w-full text-sm"><thead><tr class="text-left text-xs font-semibold text-slate-500 uppercase border-b"><th class="px-3 py-2">SKU</th><th class="px-3 py-2">Name</th><th class="px-3 py-2">Price</th><th class="px-3 py-2">Stock</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($products as $p)
            <tr><td class="px-3 py-2 font-mono text-xs">{{ $p->sku }}</td><td class="px-3 py-2"><a href="{{ route('products.show', $p->id) }}" class="hover:text-orange-600">{{ $p->name }}</a></td><td class="px-3 py-2">${{ number_format($p->price, 2) }}</td><td class="px-3 py-2">{{ $p->current_stock }}</td></tr>
            @endforeach
        </tbody></table>
        @else
        <p class="text-sm text-slate-400">No products in this category.</p>
        @endif
        <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-100">
            <a href="{{ route('categories.edit', $category->id) }}" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-lg">Edit</a>
            <a href="{{ route('categories.index') }}" class="px-4 py-2 text-sm text-slate-600">Back</a>
        </div>
    </div>
</div>
@endsection
