@extends('layouts.app')
@section('title', 'Transactions')
@section('content')
<div class="flex items-center justify-between mb-4">
    <p class="text-sm text-slate-500">Manage inbound, outbound, and adjustment transactions.</p>
    <a href="{{ route('transactions.create') }}" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-lg">+ New Transaction</a>
</div>

<div class="flex items-center gap-4 mb-4">
    <input type="text" id="search-transactions" placeholder="Search Transactions..." class="px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 w-64">
    <select id="filter-type" class="px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
        <option value="">All Types</option>
        <option value="inbound">Inbound</option>
        <option value="outbound">Outbound</option>
        <option value="adjustment">Adjustment</option>
    </select>
    <select id="filter-status" class="px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
        <option value="">All Statuses</option>
        <option value="draft">Draft</option>
        <option value="pending">Pending</option>
        <option value="completed">Completed</option>
        <option value="cancelled">Cancelled</option>
    </select>
    <button id="clear-filters" class="px-3 py-2 text-sm text-slate-600 hover:text-slate-900 border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">Clear</button>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="data-table w-full text-sm">
        <thead><tr class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider"><th class="px-4 py-3">Reference</th><th class="px-4 py-3">Type</th><th class="px-4 py-3">Contact</th><th class="px-4 py-3">User</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Date</th><th class="px-4 py-3">Actions</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($transactions as $t)
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 font-mono text-xs font-medium"><a href="{{ route('transactions.show', $t->id) }}" class="hover:text-orange-600">{{ $t->reference_no }}</a></td>
                <td class="px-4 py-3">
                    <span class="px-2 py-0.5 text-xs font-medium rounded-full
                        @if($t->type === 'inbound') bg-emerald-100 text-emerald-700
                        @elseif($t->type === 'outbound') bg-blue-100 text-blue-700
                        @else bg-slate-100 text-slate-700 @endif">
                        {{ ucfirst($t->type) }}
                    </span>
                </td>
                <td class="px-4 py-3 text-slate-500 text-xs">{{ $t->supplier_name ?? $t->customer_name ?? '—' }}</td>
                <td class="px-4 py-3 text-slate-500 text-xs">{{ $t->user_name }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-0.5 text-xs font-medium rounded-full
                        @if($t->status === 'completed') bg-emerald-100 text-emerald-700
                        @elseif($t->status === 'draft') bg-slate-100 text-slate-600
                        @elseif($t->status === 'cancelled') bg-red-100 text-red-700
                        @else bg-yellow-100 text-yellow-700 @endif">
                        {{ ucfirst($t->status) }}
                    </span>
                </td>
                <td class="px-4 py-3 text-xs text-slate-500">{{ \Carbon\Carbon::parse($t->created_at)->format('M d, Y') }}</td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('transactions.show', $t->id) }}" class="px-2 py-1 text-xs font-medium rounded-md bg-blue-600 text-white hover:bg-blue-700 transition-colors inline-flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>View</a>
                        @if(in_array($t->status, ['draft', 'pending']))
                            <a href="{{ route('transactions.edit', $t->id) }}" class="px-2 py-1 text-xs font-medium rounded-md bg-orange-500 text-white hover:bg-orange-600 transition-colors inline-flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</a>
                            <form action="{{ route('transactions.destroy', $t->id) }}" method="POST" data-ajax="true" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2 py-1 text-xs font-medium rounded-md bg-red-600 text-white hover:bg-red-700 transition-colors inline-flex items-center gap-1" onclick="return confirm('Delete this transaction?')"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Delete</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No transactions found.</td></tr> @endforelse
        </tbody>
    </table>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
        var el = document.querySelector('.data-table');
        if (!el) { console.error('[Transactions] .data-table not found'); return; }
        var table = el._dt;
        if (!table) { console.error('[Transactions] DataTable instance not found'); return; }

        var typeCol = table.column(1);
        var statusCol = table.column(4);
        var searchTimeout;

        $('#search-transactions').on('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function () {
                table.search($('#search-transactions').val()).draw();
            }, 300);
        });

        $('#filter-type').on('change', function () {
            typeCol.search(this.value).draw();
        });
        $('#filter-status').on('change', function () {
            statusCol.search(this.value).draw();
        });
        $('#clear-filters').on('click', function () {
            $('#search-transactions').val('');
            $('#filter-type, #filter-status').val('');
            table.search('').draw();
            typeCol.search('');
            statusCol.search('').draw();
        });
    }, 0);
});
</script>
@endpush
