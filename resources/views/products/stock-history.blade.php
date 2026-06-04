@extends('layouts.app')
@section('title', 'Stock History — ' . $product->name)
@section('content')
<div class="mb-4">
    <a href="{{ route('products.show', $product->id) }}" class="text-sm text-orange-600 hover:text-orange-700">&larr; Back to {{ $product->name }}</a>
    <h2 class="text-xl font-bold text-slate-900 mt-1">Stock History</h2>
</div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="data-table w-full text-sm">
            <thead>
                <tr class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Change</th>
                    <th class="px-4 py-3">Previous</th>
                    <th class="px-4 py-3">New</th>
                    <th class="px-4 py-3">Reason</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($history as $h)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 text-slate-500 text-xs">{{ \Carbon\Carbon::parse($h->created_at)->format('M d, Y H:i') }}</td>
                    <td class="px-4 py-3">{{ $h->user_name }}</td>
                    <td class="px-4 py-3">
                        <span class="font-semibold {{ $h->quantity_change > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $h->quantity_change > 0 ? '+' : '' }}{{ $h->quantity_change }}
                        </span>
                    </td>
                    <td class="px-4 py-3">{{ $h->previous_stock }}</td>
                    <td class="px-4 py-3 font-semibold">{{ $h->new_stock }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $h->reason ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No stock history recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
