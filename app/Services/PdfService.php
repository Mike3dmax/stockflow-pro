<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;

class PdfService
{
    public function generatePackingSlip($transaction, $items): \Barryvdh\DomPDF\PDF
    {
        return Pdf::loadView('pdf.packing-slip', compact('transaction', 'items'));
    }

    public function generateGRN($transaction, $items): \Barryvdh\DomPDF\PDF
    {
        return Pdf::loadView('pdf.grn', compact('transaction', 'items'));
    }

    public function generateStockReport($products, $totalValue): \Barryvdh\DomPDF\PDF
    {
        return Pdf::loadView('pdf.stock-report', compact('products', 'totalValue'));
    }
}
