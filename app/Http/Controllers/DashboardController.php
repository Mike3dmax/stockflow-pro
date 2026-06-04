<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = DB::table('products')->count();
        $lowStockItems = DB::table('products')->whereColumn('current_stock', '<=', 'reorder_level')->count();
        $pendingInbounds = DB::table('transactions')->where('type', 'inbound')->where('status', 'pending')->count();
        $pendingOutbounds = DB::table('transactions')->where('type', 'outbound')->where('status', 'pending')->count();
        $totalValue = DB::table('products')->select(DB::raw('COALESCE(SUM(current_stock * price), 0) as total'))->first()->total;

        $stockMovements = DB::table('stock_history')
            ->select(DB::raw("DATE(created_at) as date"), DB::raw("SUM(CASE WHEN quantity_change > 0 THEN quantity_change ELSE 0 END) as inbound"), DB::raw("SUM(CASE WHEN quantity_change < 0 THEN ABS(quantity_change) ELSE 0 END) as outbound"))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy(DB::raw('DATE(created_at)'))
            ->get();

        $topProducts = DB::table('transaction_items')
            ->select('transaction_items.product_id', DB::raw('SUM(transaction_items.quantity) as total_qty'))
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transactions.status', 'completed')
            ->groupBy('transaction_items.product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();
        $topProductIds = $topProducts->pluck('product_id');
        $productNames = DB::table('products')->whereIn('id', $topProductIds)->pluck('name', 'id');
        $topProducts = $topProducts->map(function($p) use ($productNames) {
            $p->product_name = $productNames[$p->product_id] ?? 'Unknown';
            return $p;
        });

        $categoryDistribution = DB::table('products')
            ->select('products.category_id', DB::raw('SUM(products.current_stock) as total_stock'))
            ->groupBy('products.category_id')
            ->get();
        $catIds = $categoryDistribution->pluck('category_id');
        $catNames = DB::table('categories')->whereIn('id', $catIds)->pluck('name', 'id');
        $categoryDistribution = $categoryDistribution->map(function($c) use ($catNames) {
            $c->category_name = $catNames[$c->category_id] ?? 'Uncategorized';
            return $c;
        });

        $lowStockAlerts = DB::table('products')
            ->whereColumn('current_stock', '<=', 'reorder_level')
            ->orderBy('current_stock')
            ->limit(10)
            ->get();

        $recentTransactions = DB::table('transactions')
            ->leftJoin('users', 'transactions.user_id', '=', 'users.id')
            ->select('transactions.*', 'users.name as user_name')
            ->orderBy('transactions.id', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalProducts', 'lowStockItems', 'pendingInbounds', 'pendingOutbounds',
            'totalValue', 'stockMovements', 'topProducts', 'categoryDistribution',
            'lowStockAlerts', 'recentTransactions'
        ));
    }
}
