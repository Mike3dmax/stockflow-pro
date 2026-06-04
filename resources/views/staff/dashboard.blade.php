@extends('layouts.app')
@section('title', 'Staff Dashboard')
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-emerald-500 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75l3 3m0 0l3-3m-3 3v-7.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <div><div class="text-2xl font-bold text-slate-900">{{ $pendingInbounds->count() }}</div><div class="text-xs text-slate-500">Pending Inbounds</div></div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 11.25l-3-3m0 0l-3 3m3-3v7.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <div><div class="text-2xl font-bold text-slate-900">{{ $pendingOutbounds->count() }}</div><div class="text-xs text-slate-500">Pending Outbounds</div></div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-red-500 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg></div>
        <div><div class="text-2xl font-bold text-slate-900">{{ $lowStockCount }}</div><div class="text-xs text-slate-500">Low Stock Items</div></div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-violet-500 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25z"/></svg></div>
        <div><div class="text-sm font-semibold text-slate-900">Quick Actions</div></div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="text-sm font-semibold text-slate-700 mb-4">Pending Inbound Orders</h3>
        <div class="space-y-2">
            @forelse($pendingInbounds as $t)
                <div class="flex items-center justify-between px-3 py-2 bg-slate-50 rounded-lg text-sm">
                    <span class="font-medium">{{ $t->reference_no }}</span>
                    <span class="text-xs text-slate-500">{{ $t->supplier_name ?? '—' }}</span>
                </div>
            @empty <p class="text-sm text-slate-500">No pending inbound orders.</p> @endforelse
        </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="text-sm font-semibold text-slate-700 mb-4">Pending Outbound Orders</h3>
        <div class="space-y-2">
            @forelse($pendingOutbounds as $t)
                <div class="flex items-center justify-between px-3 py-2 bg-slate-50 rounded-lg text-sm">
                    <span class="font-medium">{{ $t->reference_no }}</span>
                    <span class="text-xs text-slate-500">{{ $t->customer_name ?? '—' }}</span>
                </div>
            @empty <p class="text-sm text-slate-500">No pending outbound orders.</p> @endforelse
        </div>
    </div>
</div>
@endsection
