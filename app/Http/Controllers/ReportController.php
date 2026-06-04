<?php

namespace App\Http\Controllers;

use App\Services\PdfService;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    protected PdfService $pdfService;

    public function __construct(PdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function stockReport()
    {
        $products = DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name')
            ->orderBy('products.name')
            ->get();
        $totalValue = $products->sum(fn($p) => $p->current_stock * $p->price);

        return $this->pdfService->generateStockReport($products, $totalValue)
            ->stream('stock-report.pdf');
    }
}
