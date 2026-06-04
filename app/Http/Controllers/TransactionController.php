<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Services\InventoryService;
use App\Services\PdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    protected InventoryService $inventoryService;
    protected PdfService $pdfService;

    public function __construct(InventoryService $inventoryService, PdfService $pdfService)
    {
        $this->inventoryService = $inventoryService;
        $this->pdfService = $pdfService;
    }

    public function index()
    {
        $transactions = DB::table('transactions')
            ->leftJoin('users', 'transactions.user_id', '=', 'users.id')
            ->leftJoin('suppliers', 'transactions.supplier_id', '=', 'suppliers.id')
            ->leftJoin('customers', 'transactions.customer_id', '=', 'customers.id')
            ->select('transactions.*', 'users.name as user_name', 'suppliers.name as supplier_name', 'customers.name as customer_name')
            ->orderBy('transactions.id', 'desc')
            ->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $suppliers = DB::table('suppliers')->pluck('name', 'id');
        $customers = DB::table('customers')->pluck('name', 'id');
        $products = DB::table('products')->select('id', 'name', 'sku', 'current_stock', 'price')->get();
        return view('transactions.create', compact('suppliers', 'customers', 'products'));
    }

    public function store(StoreTransactionRequest $request)
    {
        $data = $request->validated();
        $data['reference_no'] = InventoryService::generateReference(
            $data['type'] === 'inbound' ? 'GRN' : ($data['type'] === 'outbound' ? 'SHP' : 'ADJ')
        );
        $data['user_id'] = auth()->id();
        $data['status'] = 'draft';

        $id = DB::table('transactions')->insertGetId($data);

        foreach ($data['items'] as $item) {
            DB::table('transaction_items')->insert([
                'transaction_id' => $id,
                'product_id'     => $item['product_id'],
                'quantity'       => $item['quantity'],
                'unit_price'     => $item['unit_price'],
                'total_price'    => $item['quantity'] * $item['unit_price'],
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Transaction created successfully.', 'redirect' => route('transactions.show', $id)]);
    }

    public function show(int $id)
    {
        $transaction = DB::table('transactions')
            ->leftJoin('users', 'transactions.user_id', '=', 'users.id')
            ->leftJoin('suppliers', 'transactions.supplier_id', '=', 'suppliers.id')
            ->leftJoin('customers', 'transactions.customer_id', '=', 'customers.id')
            ->select('transactions.*', 'users.name as user_name', 'suppliers.name as supplier_name', 'customers.name as customer_name')
            ->where('transactions.id', $id)
            ->first();
        abort_unless($transaction, 404);

        $items = DB::table('transaction_items')
            ->leftJoin('products', 'transaction_items.product_id', '=', 'products.id')
            ->select('transaction_items.*', 'products.name as product_name', 'products.sku as product_sku')
            ->where('transaction_items.transaction_id', $id)
            ->get();

        return view('transactions.show', compact('transaction', 'items'));
    }

    public function edit(int $id)
    {
        $transaction = DB::table('transactions')->where('id', $id)->first();
        abort_unless($transaction, 404);

        $items = DB::table('transaction_items')
            ->leftJoin('products', 'transaction_items.product_id', '=', 'products.id')
            ->select('transaction_items.*', 'products.name as product_name', 'products.sku as product_sku')
            ->where('transaction_items.transaction_id', $id)
            ->get();
        $suppliers = DB::table('suppliers')->pluck('name', 'id');
        $customers = DB::table('customers')->pluck('name', 'id');
        $products = DB::table('products')->select('id', 'name', 'sku', 'current_stock', 'price')->get();
        return view('transactions.edit', compact('transaction', 'items', 'suppliers', 'customers', 'products'));
    }

    public function update(StoreTransactionRequest $request, int $id)
    {
        $transaction = DB::table('transactions')->where('id', $id)->first();
        abort_unless($transaction, 404);

        if ($transaction->status !== 'draft') {
            return response()->json(['success' => false, 'message' => 'Only draft transactions can be updated.'], 422);
        }

        $data = $request->validated();
        DB::table('transactions')->where('id', $id)->update($data);
        DB::table('transaction_items')->where('transaction_id', $id)->delete();

        foreach ($data['items'] as $item) {
            DB::table('transaction_items')->insert([
                'transaction_id' => $id,
                'product_id'     => $item['product_id'],
                'quantity'       => $item['quantity'],
                'unit_price'     => $item['unit_price'],
                'total_price'    => $item['quantity'] * $item['unit_price'],
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Transaction updated successfully.', 'redirect' => route('transactions.show', $id)]);
    }

    public function destroy(int $id)
    {
        $transaction = DB::table('transactions')->where('id', $id)->first();
        abort_unless($transaction, 404);

        if ($transaction->status === 'completed') {
            return response()->json(['success' => false, 'message' => 'Cannot delete a completed transaction.'], 422);
        }
        DB::table('transaction_items')->where('transaction_id', $id)->delete();
        DB::table('transactions')->where('id', $id)->delete();
        return response()->json(['success' => true, 'message' => 'Transaction deleted.', 'redirect' => route('transactions.index')]);
    }

    public function process(int $id)
    {
        $transaction = DB::table('transactions')->where('id', $id)->first();
        abort_unless($transaction, 404);

        if ($transaction->status !== 'draft') {
            return response()->json(['success' => false, 'message' => 'Transaction already processed or cancelled.'], 422);
        }

        try {
            if ($transaction->type === 'inbound') {
                $this->inventoryService->processInbound($id, auth()->id());
            } elseif ($transaction->type === 'outbound') {
                $this->inventoryService->processOutbound($id, auth()->id());
            } else {
                DB::table('transactions')->where('id', $id)->update(['status' => 'completed']);
            }

            return response()->json(['success' => true, 'message' => 'Transaction processed successfully.', 'redirect' => route('transactions.show', $id)]);
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function cancel(int $id)
    {
        $transaction = DB::table('transactions')->where('id', $id)->first();
        abort_unless($transaction, 404);

        if ($transaction->status === 'completed') {
            return response()->json(['success' => false, 'message' => 'Cannot cancel a completed transaction.'], 422);
        }
        DB::table('transactions')->where('id', $id)->update(['status' => 'cancelled']);
        return response()->json(['success' => true, 'message' => 'Transaction cancelled.', 'redirect' => route('transactions.show', $id)]);
    }

    public function printPackingSlip(int $id)
    {
        $transaction = DB::table('transactions')
            ->leftJoin('users', 'transactions.user_id', '=', 'users.id')
            ->leftJoin('customers', 'transactions.customer_id', '=', 'customers.id')
            ->select('transactions.*', 'users.name as user_name', 'customers.name as customer_name')
            ->where('transactions.id', $id)
            ->first();
        abort_unless($transaction, 404);

        if ($transaction->type !== 'outbound') {
            return back()->with('error', 'Packing slips are only for outbound transactions.');
        }

        $items = DB::table('transaction_items')
            ->leftJoin('products', 'transaction_items.product_id', '=', 'products.id')
            ->select('transaction_items.*', 'products.name as product_name', 'products.sku as product_sku')
            ->where('transaction_items.transaction_id', $id)
            ->get();

        return $this->pdfService->generatePackingSlip($transaction, $items)->stream("packing-slip-{$transaction->reference_no}.pdf");
    }

    public function printGRN(int $id)
    {
        $transaction = DB::table('transactions')
            ->leftJoin('users', 'transactions.user_id', '=', 'users.id')
            ->leftJoin('suppliers', 'transactions.supplier_id', '=', 'suppliers.id')
            ->select('transactions.*', 'users.name as user_name', 'suppliers.name as supplier_name')
            ->where('transactions.id', $id)
            ->first();
        abort_unless($transaction, 404);

        if ($transaction->type !== 'inbound') {
            return back()->with('error', 'GRN is only for inbound transactions.');
        }

        $items = DB::table('transaction_items')
            ->leftJoin('products', 'transaction_items.product_id', '=', 'products.id')
            ->select('transaction_items.*', 'products.name as product_name', 'products.sku as product_sku')
            ->where('transaction_items.transaction_id', $id)
            ->get();

        return $this->pdfService->generateGRN($transaction, $items)->stream("grn-{$transaction->reference_no}.pdf");
    }
}
