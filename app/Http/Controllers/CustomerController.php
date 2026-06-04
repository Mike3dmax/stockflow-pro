<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = DB::table('customers')->orderBy('id', 'desc')->get();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:30',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        DB::table('customers')->insert($validated);
        return response()->json(['success' => true, 'message' => 'Customer created.', 'redirect' => route('customers.index')]);
    }

    public function show(int $id)
    {
        $customer = DB::table('customers')->where('id', $id)->first();
        abort_unless($customer, 404);
        $transactions = DB::table('transactions')->where('customer_id', $id)->get();
        return view('customers.show', compact('customer', 'transactions'));
    }

    public function edit(int $id)
    {
        $customer = DB::table('customers')->where('id', $id)->first();
        abort_unless($customer, 404);
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:30',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        DB::table('customers')->where('id', $id)->update($validated);
        return response()->json(['success' => true, 'message' => 'Customer updated.', 'redirect' => route('customers.index')]);
    }

    public function destroy(int $id)
    {
        DB::table('customers')->where('id', $id)->delete();
        return response()->json(['success' => true, 'message' => 'Customer deleted.', 'redirect' => route('customers.index')]);
    }
}
