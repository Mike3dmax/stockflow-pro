@extends('layouts.app')
@section('title', 'Suppliers')
@section('content')
<div class="flex items-center justify-between mb-4">
    <p class="text-sm text-slate-500">Manage your vendor contacts for inbound logistics.</p>
    <a href="{{ route('suppliers.create') }}" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-lg">+ Add Supplier</a>
</div>
<div class="flex items-center gap-4 mb-4">
    <input type="text" id="search-suppliers" placeholder="Search Suppliers..." class="px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 w-64">
    <button id="clear-filters" class="px-3 py-2 text-sm text-slate-600 hover:text-slate-900 border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">Clear</button>
</div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="data-table w-full text-sm">
        <thead><tr class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider"><th class="px-4 py-3">Name</th><th class="px-4 py-3">Contact</th><th class="px-4 py-3">Phone</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Actions</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($suppliers as $s)
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 font-medium"><a href="{{ route('suppliers.show', $s->id) }}" class="hover:text-orange-600">{{ $s->name }}</a></td>
                <td class="px-4 py-3 text-slate-500">{{ $s->contact_person ?? '—' }}</td>
                <td class="px-4 py-3">{{ $s->phone ?? '—' }}</td>
                <td class="px-4 py-3">{{ $s->email ?? '—' }}</td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('suppliers.show', $s->id) }}" class="px-2 py-1 text-xs font-medium rounded-md bg-blue-600 text-white hover:bg-blue-700 transition-colors inline-flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>View</a>
                        <a href="{{ route('suppliers.edit', $s->id) }}" class="px-2 py-1 text-xs font-medium rounded-md bg-orange-500 text-white hover:bg-orange-600 transition-colors inline-flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</a>
                        <form action="{{ route('suppliers.destroy', $s->id) }}" method="POST" data-ajax="true" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-2 py-1 text-xs font-medium rounded-md bg-red-600 text-white hover:bg-red-700 transition-colors inline-flex items-center gap-1" onclick="return confirm('Delete?')"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No suppliers.</td></tr> @endforelse
        </tbody>
    </table>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
        var el = document.querySelector('.data-table');
        if (!el) { console.error('[Suppliers] .data-table not found'); return; }
        var table = el._dt;
        if (!table) { console.error('[Suppliers] DataTable instance not found'); return; }

        var searchTimeout;

        $('#search-suppliers').on('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function () {
                table.search($('#search-suppliers').val()).draw();
            }, 300);
        });

        $('#clear-filters').on('click', function () {
            $('#search-suppliers').val('');
            table.search('').draw();
        });
    }, 0);
});
</script>
@endpush
