@extends('layouts.app')
@section('title', 'Products')
@section('content')
<div class="flex items-center justify-between mb-4">
    <div><p class="text-sm text-slate-500">Manage your product catalog, track stock levels, and generate barcodes.</p></div>
    <a href="{{ route('products.create') }}" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-lg transition-colors">+ Add Product</a>
</div>
<div class="flex flex-wrap items-center gap-4 mb-4">
    <input type="text" id="search-products" placeholder="Search Products..." class="px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 w-64">
    <select id="filter-category" class="px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
        <option value="">All Categories</option>
        @foreach($categories as $id => $name)
            <option value="{{ $name }}">{{ $name }}</option>
        @endforeach
    </select>
    <select id="filter-stock" class="px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
        <option value="">All Stock Status</option>
        <option value="In Stock">In Stock</option>
        <option value="Low Stock">Low Stock</option>
    </select>
    <button id="clear-filters" class="px-3 py-2 text-sm text-slate-600 hover:text-slate-900 border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">Clear</button>
</div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="data-table w-full text-sm">
            <thead>
                <tr class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    <th class="px-4 py-3">SKU</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Price</th>
                    <th class="px-4 py-3">Stock</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($products as $p)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $p->sku }}</td>
                    <td class="px-4 py-3 font-medium text-slate-800"><a href="{{ route('products.show', $p->id) }}" class="hover:text-orange-600">{{ $p->name }}</a></td>
                    <td class="px-4 py-3 text-slate-500">{{ $p->category_name ?? '—' }}</td>
                    <td class="px-4 py-3">${{ number_format($p->price, 2) }}</td>
                    <td class="px-4 py-3 font-semibold">{{ $p->current_stock }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 text-xs font-medium rounded-full {{ \App\Models\Product::isLowStock($p->current_stock, $p->reorder_level) ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                            {{ \App\Models\Product::isLowStock($p->current_stock, $p->reorder_level) ? 'Low Stock' : 'In Stock' }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('products.show', $p->id) }}" class="px-2 py-1 text-xs font-medium rounded-md bg-blue-600 text-white hover:bg-blue-700 transition-colors inline-flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>View</a>
                            <a href="{{ route('products.edit', $p->id) }}" class="px-2 py-1 text-xs font-medium rounded-md bg-orange-500 text-white hover:bg-orange-600 transition-colors inline-flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>Edit</a>
                            <a href="{{ route('products.stock-history', $p->id) }}" class="px-2 py-1 text-xs font-medium rounded-md bg-cyan-600 text-white hover:bg-cyan-700 transition-colors inline-flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>History</a>
                            <form action="{{ route('products.destroy', $p->id) }}" method="POST" data-ajax="true" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2 py-1 text-xs font-medium rounded-md bg-red-600 text-white hover:bg-red-700 transition-colors inline-flex items-center gap-1" onclick="return confirm('Delete this product?')"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No products yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<style>
#search-products.searching { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23f97316' stroke-width='2'%3E%3Ccircle cx='12' cy='12' r='10' stroke-dasharray='31.4 31.4' stroke-linecap='round'%3E%3CanimateTransform attributeName='transform' type='rotate' from='0 12 12' to='360 12 12' dur='1s' repeatCount='indefinite'/%3E%3C/circle%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 8px center; background-size: 18px; }
.dataTables_wrapper .dataTables_empty { padding: 2rem; text-align: center; color: #94a3b8; font-size: 0.875rem; }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
        var el = document.querySelector('.data-table');
        if (!el) { console.error('[Products] .data-table not found'); return; }
        var table = el._dt;
        if (!table) { console.error('[Products] DataTable instance (_dt) not found on .data-table'); return; }

        var categoryCol = table.column(2);
        var statusCol = table.column(5);
        var searchTimeout;

        var $search = $('#search-products');
        var $category = $('#filter-category');
        var $status = $('#filter-stock');
        var $clear = $('#clear-filters');

        $search.on('input', function () {
            clearTimeout(searchTimeout);
            $search.addClass('searching');
            searchTimeout = setTimeout(function () {
                table.search($search.val()).draw();
                $search.removeClass('searching');
            }, 300);
        });

        $category.on('change', function () {
            categoryCol.search(this.value).draw();
        });

        $status.on('change', function () {
            statusCol.search(this.value).draw();
        });

        $clear.on('click', function () {
            $search.val('').removeClass('searching');
            $category.val('');
            $status.val('');
            table.search('').draw();
            categoryCol.search('');
            statusCol.search('').draw();
        });
    }, 0);
});
</script>
@endpush
