<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = DB::table('suppliers')->orderBy('id', 'desc')->get();
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:30',
            'email'          => 'nullable|email|max:255',
            'address'        => 'nullable|string',
        ]);

        DB::table('suppliers')->insert($validated);
        return response()->json(['success' => true, 'message' => 'Supplier created.', 'redirect' => route('suppliers.index')]);
    }

    public function show(int $id)
    {
        $supplier = DB::table('suppliers')->where('id', $id)->first();
        abort_unless($supplier, 404);
        $transactions = DB::table('transactions')->where('supplier_id', $id)->get();
        return view('suppliers.show', compact('supplier', 'transactions'));
    }

    public function edit(int $id)
    {
        $supplier = DB::table('suppliers')->where('id', $id)->first();
        abort_unless($supplier, 404);
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:30',
            'email'          => 'nullable|email|max:255',
            'address'        => 'nullable|string',
        ]);

        DB::table('suppliers')->where('id', $id)->update($validated);
        return response()->json(['success' => true, 'message' => 'Supplier updated.', 'redirect' => route('suppliers.index')]);
    }

    public function destroy(int $id)
    {
        DB::table('suppliers')->where('id', $id)->delete();
        return response()->json(['success' => true, 'message' => 'Supplier deleted.', 'redirect' => route('suppliers.index')]);
    }
}
