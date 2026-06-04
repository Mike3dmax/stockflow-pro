@extends('layouts.app')
@section('title', 'Edit Supplier')
@section('content')
<div class="max-w-lg mx-auto">
    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST" data-ajax="true" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        @csrf @method('PUT')
        <div class="grid sm:grid-cols-2 gap-4">
            <div><label class="block text-sm font-medium text-slate-700 mb-1">Name</label><input type="text" name="name" value="{{ old('name', $supplier->name) }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm"></div>
            <div><label class="block text-sm font-medium text-slate-700 mb-1">Contact Person</label><input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm"></div>
            <div><label class="block text-sm font-medium text-slate-700 mb-1">Phone</label><input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm"></div>
            <div><label class="block text-sm font-medium text-slate-700 mb-1">Email</label><input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm"></div>
        </div>
        <div><label class="block text-sm font-medium text-slate-700 mb-1">Address</label><textarea name="address" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">{{ old('address', $supplier->address) }}</textarea></div>
        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-lg">Update</button>
            <a href="{{ route('suppliers.index') }}" class="px-4 py-2 text-sm text-slate-600">Cancel</a>
        </div>
    </form>
</div>
@endsection
