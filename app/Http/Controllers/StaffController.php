<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffController extends Controller
{
    public function dashboard()
    {
        $pendingInbounds = DB::table('transactions')
            ->leftJoin('suppliers', 'transactions.supplier_id', '=', 'suppliers.id')
            ->select('transactions.*', 'suppliers.name as supplier_name')
            ->where('transactions.type', 'inbound')
            ->where('transactions.status', 'pending')
            ->orderBy('transactions.id', 'desc')
            ->limit(10)
            ->get();

        $pendingOutbounds = DB::table('transactions')
            ->leftJoin('customers', 'transactions.customer_id', '=', 'customers.id')
            ->select('transactions.*', 'customers.name as customer_name')
            ->where('transactions.type', 'outbound')
            ->where('transactions.status', 'pending')
            ->orderBy('transactions.id', 'desc')
            ->limit(10)
            ->get();

        $lowStockCount = DB::table('products')->whereColumn('current_stock', '<=', 'reorder_level')->count();

        return view('staff.dashboard', compact('pendingInbounds', 'pendingOutbounds', 'lowStockCount'));
    }

    public function pickList($id)
    {
        $transaction = DB::table('transactions')
            ->leftJoin('customers', 'transactions.customer_id', '=', 'customers.id')
            ->select('transactions.*', 'customers.name as customer_name')
            ->where('transactions.id', $id)
            ->first();
        abort_unless($transaction, 404);
        if ($transaction->type !== 'outbound') {
            return response()->json(['success' => false, 'message' => 'Not an outbound transaction.'], 422);
        }
        $items = DB::table('transaction_items')
            ->leftJoin('products', 'transaction_items.product_id', '=', 'products.id')
            ->select('transaction_items.*', 'products.name as product_name', 'products.sku as product_sku')
            ->where('transaction_items.transaction_id', $id)
            ->get();
        return view('staff.pick-list', compact('transaction', 'items'));
    }
}
