@extends('layouts.app')
@section('title', 'Pick List — ' . $transaction->reference_no)
@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-lg font-bold text-slate-900">Pick List — {{ $transaction->reference_no }}</h2>
        <p class="text-sm text-slate-500">Customer: {{ $transaction->customer_name ?? '—' }}</p>
        <table class="w-full text-sm mt-4">
            <thead><tr class="text-left text-xs font-semibold text-slate-500 uppercase border-b"><th class="px-3 py-2">Item</th><th class="px-3 py-2">SKU</th><th class="px-3 py-2">Qty to Pick</th><th class="px-3 py-2">Location</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($items as $item)
                <tr><td class="px-3 py-2">{{ $item->product_name }}</td><td class="px-3 py-2 font-mono text-xs">{{ $item->product_sku }}</td><td class="px-3 py-2 font-semibold">{{ $item->quantity }}</td><td class="px-3 py-2 text-slate-500">—</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
