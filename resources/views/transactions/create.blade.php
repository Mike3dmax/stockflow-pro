@extends('layouts.app')
@section('title', 'Create Transaction')
@section('content')
<div class="max-w-3xl mx-auto">
    <form action="{{ route('transactions.store') }}" method="POST" data-ajax="true" x-data="transactionForm()">
        @csrf
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4 mb-6">
            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Type</label>
                    <select name="type" x-model="type" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                        <option value="inbound">Inbound (GRN)</option>
                        <option value="outbound">Outbound (Shipment)</option>
                        <option value="adjustment">Adjustment</option>
                    </select>
                </div>
                <div x-show="type === 'inbound'">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Supplier</label>
                    <select name="supplier_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                        <option value="">—</option>
                        @foreach($suppliers as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div x-show="type === 'outbound'">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Customer</label>
                    <select name="customer_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                        <option value="">—</option>
                        @foreach($customers as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Notes</label>
                <textarea name="notes" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">{{ old('notes') }}</textarea>
            </div>
        </div>

        {{-- Items --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-700">Line Items</h3>
                <button type="button" @click="addItem()" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium rounded-lg transition-colors">+ Add Item</button>
            </div>
            <template x-for="(item, index) in items" :key="index">
                <div class="grid grid-cols-12 gap-3 items-end p-3 bg-slate-50 rounded-lg">
                    <div class="col-span-4">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Product</label>
                        <select :name="`items[${index}][product_id]`" x-model="item.product_id" class="w-full px-2 py-1.5 border border-slate-300 rounded text-sm" required>
                            <option value="">Select...</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id }}" data-price="{{ $p->price }}" data-stock="{{ $p->current_stock }}">{{ $p->name }} ({{ $p->sku }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Quantity</label>
                        <input type="number" :name="`items[${index}][quantity]`" x-model="item.quantity" @input="updateTotal(index)" min="1" class="w-full px-2 py-1.5 border border-slate-300 rounded text-sm" required>
                    </div>
                    <div class="col-span-3">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Unit Price</label>
                        <input type="number" step="0.01" :name="`items[${index}][unit_price]`" x-model="item.unit_price" @input="updateTotal(index)" class="w-full px-2 py-1.5 border border-slate-300 rounded text-sm" required>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Total</label>
                        <p class="py-1.5 text-sm font-semibold text-slate-800" x-text="`$${item.total}`"></p>
                    </div>
                    <div class="col-span-1">
                        <button type="button" @click="removeItem(index)" class="text-red-400 hover:text-red-600 p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            </template>
            <p x-show="items.length === 0" class="text-sm text-slate-400 text-center py-4">No items added. Click "Add Item" to begin.</p>

            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <button type="submit" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-lg">Create Transaction</button>
                <a href="{{ route('transactions.index') }}" class="px-4 py-2 text-sm text-slate-600">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function transactionForm() {
    return {
        type: 'inbound',
        items: [],
        addItem() {
            this.items.push({ product_id: '', quantity: 1, unit_price: 0, total: '0.00' });
        },
        removeItem(index) {
            this.items.splice(index, 1);
        },
        updateTotal(index) {
            const item = this.items[index];
            const qty = parseFloat(item.quantity) || 0;
            const price = parseFloat(item.unit_price) || 0;
            item.total = (qty * price).toFixed(2);
        }
    }
}
</script>
@endpush
