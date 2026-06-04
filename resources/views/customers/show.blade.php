@extends('layouts.app')
@section('title', $customer->name)
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-xl font-bold text-slate-900">{{ $customer->name }}</h2>
        <div class="grid sm:grid-cols-3 gap-4 mt-4 mb-6">
            <div class="bg-slate-50 rounded-lg p-3"><span class="text-xs text-slate-500">Phone</span><p class="font-semibold">{{ $customer->phone ?? '—' }}</p></div>
            <div class="bg-slate-50 rounded-lg p-3"><span class="text-xs text-slate-500">Email</span><p class="font-semibold">{{ $customer->email ?? '—' }}</p></div>
        </div>
        @if($customer->address)<div class="mb-6"><h4 class="text-sm font-semibold text-slate-700 mb-1">Address</h4><p class="text-sm text-slate-500">{{ $customer->address }}</p></div>@endif
        <div class="flex items-center gap-3">
            <a href="{{ route('customers.edit', $customer->id) }}" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-lg">Edit</a>
            <a href="{{ route('customers.index') }}" class="px-4 py-2 text-sm text-slate-600">Back</a>
        </div>
    </div>
</div>
@endsection
