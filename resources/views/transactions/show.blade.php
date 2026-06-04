@extends('layouts.app')
@section('title', $transaction->reference_no)
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900">{{ $transaction->reference_no }}</h2>
                <p class="text-sm text-slate-500">Created by {{ $transaction->user_name }} on {{ \Carbon\Carbon::parse($transaction->created_at)->format('M d, Y H:i') }}</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 text-sm font-medium rounded-full
                    @if($transaction->type === 'inbound') bg-emerald-100 text-emerald-700
                    @elseif($transaction->type === 'outbound') bg-blue-100 text-blue-700
                    @else bg-slate-100 text-slate-700 @endif">{{ ucfirst($transaction->type) }}</span>
                <span class="px-3 py-1 text-sm font-medium rounded-full
                    @if($transaction->status === 'completed') bg-emerald-100 text-emerald-700
                    @elseif($transaction->status === 'draft') bg-slate-100 text-slate-600
                    @elseif($transaction->status === 'cancelled') bg-red-100 text-red-700
                    @else bg-yellow-100 text-yellow-700 @endif">{{ ucfirst($transaction->status) }}</span>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 mb-6">
            @if($transaction->supplier_name)
                <div class="bg-slate-50 rounded-lg p-3"><span class="text-xs text-slate-500">Supplier</span><p class="font-semibold">{{ $transaction->supplier_name }}</p></div>
            @endif
            @if($transaction->customer_name)
                <div class="bg-slate-50 rounded-lg p-3"><span class="text-xs text-slate-500">Customer</span><p class="font-semibold">{{ $transaction->customer_name }}</p></div>
            @endif
            @if($transaction->notes)
                <div class="bg-slate-50 rounded-lg p-3 col-span-2"><span class="text-xs text-slate-500">Notes</span><p class="text-sm">{{ $transaction->notes }}</p></div>
            @endif
        </div>

        <h3 class="text-sm font-semibold text-slate-700 mb-3">Line Items</h3>
        <table class="w-full text-sm">
            <thead><tr class="text-left text-xs font-semibold text-slate-500 uppercase border-b border-slate-200"><th class="px-3 py-2">Product</th><th class="px-3 py-2">SKU</th><th class="px-3 py-2">Qty</th><th class="px-3 py-2">Unit Price</th><th class="px-3 py-2">Total</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($items as $item)
                <tr>
                    <td class="px-3 py-2 font-medium">{{ $item->product_name }}</td>
                    <td class="px-3 py-2 font-mono text-xs text-slate-500">{{ $item->product_sku }}</td>
                    <td class="px-3 py-2">{{ $item->quantity }}</td>
                    <td class="px-3 py-2">${{ number_format($item->unit_price, 2) }}</td>
                    <td class="px-3 py-2 font-semibold">${{ number_format($item->total_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="font-semibold text-slate-900 border-t-2 border-slate-200">
                    <td colspan="4" class="px-3 py-2 text-right">Total:</td>
                    <td class="px-3 py-2">${{ number_format(collect($items)->sum('total_price'), 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-100">
            @if($transaction->status === 'draft')
                @if(Auth::user()->isAdmin())
                    <form action="{{ route('transactions.process', $transaction->id) }}" method="POST" data-ajax="true" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-medium rounded-lg" onclick="return confirm('Process this transaction? Stock will be updated.')">Process</button>
                    </form>
                    <a href="{{ route('transactions.edit', $transaction->id) }}" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-lg">Edit</a>
                @endif
                <form action="{{ route('transactions.cancel', $transaction->id) }}" method="POST" data-ajax="true" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 text-sm font-medium rounded-lg">Cancel</button>
                </form>
            @endif
            @if($transaction->status === 'completed')
                @if($transaction->type === 'inbound')
                    <a href="{{ route('transactions.print-grn', $transaction->id) }}" class="px-4 py-2 bg-cyan-500 hover:bg-cyan-600 text-white text-sm font-medium rounded-lg" target="_blank">Print GRN</a>
                @elseif($transaction->type === 'outbound')
                    <a href="{{ route('transactions.print-packing-slip', $transaction->id) }}" class="px-4 py-2 bg-cyan-500 hover:bg-cyan-600 text-white text-sm font-medium rounded-lg" target="_blank">Print Packing Slip</a>
                @endif
            @endif
            <a href="{{ route('transactions.index') }}" class="px-4 py-2 text-sm text-slate-600">Back</a>
        </div>
    </div>
</div>
@endsection
