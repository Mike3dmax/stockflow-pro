@extends('layouts.app')
@section('title', $supplier->name)
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-xl font-bold text-slate-900">{{ $supplier->name }}</h2>
        <div class="grid sm:grid-cols-3 gap-4 mt-4 mb-6">
            <div class="bg-slate-50 rounded-lg p-3"><span class="text-xs text-slate-500">Contact Person</span><p class="font-semibold">{{ $supplier->contact_person ?? '—' }}</p></div>
            <div class="bg-slate-50 rounded-lg p-3"><span class="text-xs text-slate-500">Phone</span><p class="font-semibold">{{ $supplier->phone ?? '—' }}</p></div>
            <div class="bg-slate-50 rounded-lg p-3"><span class="text-xs text-slate-500">Email</span><p class="font-semibold">{{ $supplier->email ?? '—' }}</p></div>
        </div>
        @if($supplier->address)<div class="mb-6"><h4 class="text-sm font-semibold text-slate-700 mb-1">Address</h4><p class="text-sm text-slate-500">{{ $supplier->address }}</p></div>@endif
        <div class="flex items-center gap-3">
            <a href="{{ route('suppliers.edit', $supplier->id) }}" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-lg">Edit</a>
            <a href="{{ route('suppliers.index') }}" class="px-4 py-2 text-sm text-slate-600">Back</a>
        </div>
    </div>
    @if(count($transactions))
    <div class="bg-white rounded-xl border border-slate-200 p-6 mt-6">
        <h3 class="text-sm font-semibold text-slate-700 mb-4">Transactions</h3>
        <table class="data-table w-full text-sm"><thead><tr class="text-left text-xs font-semibold text-slate-500 uppercase"><th class="px-3 py-2">Ref</th><th class="px-3 py-2">Type</th><th class="px-3 py-2">Status</th><th class="px-3 py-2">Date</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($transactions as $t)
            <tr><td class="px-3 py-2">{{ $t->reference_no }}</td><td class="px-3 py-2">{{ ucfirst($t->type) }}</td><td class="px-3 py-2">{{ ucfirst($t->status) }}</td><td class="px-3 py-2 text-xs text-slate-500">{{ \Carbon\Carbon::parse($t->created_at)->format('M d, Y') }}</td></tr>
            @endforeach
        </tbody></table>
    </div>
    @endif
</div>
@endsection
