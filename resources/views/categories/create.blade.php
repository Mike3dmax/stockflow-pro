@extends('layouts.app')
@section('title', 'Create Category')
@section('content')
<div class="max-w-lg mx-auto">
    <form action="{{ route('categories.store') }}" method="POST" data-ajax="true" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">{{ old('description') }}</textarea>
        </div>
        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-lg">Create</button>
            <a href="{{ route('categories.index') }}" class="px-4 py-2 text-sm text-slate-600">Cancel</a>
        </div>
    </form>
</div>
@endsection
