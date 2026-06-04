<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Packing Slip — {{ $transaction->reference_no }}</title>
    <style>
        body { font-family: 'Inter', sans-serif; font-size: 12px; color: #334155; }
        .header { border-bottom: 2px solid #F97316; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { color: #0F172A; font-size: 20px; margin: 0; }
        .details { margin-bottom: 20px; }
        .details table { width: 100%; }
        .details td { padding: 3px 0; font-size: 11px; }
        table.items { width: 100%; border-collapse: collapse; }
        table.items th { background: #F1F5F9; text-align: left; padding: 8px 6px; font-size: 10px; text-transform: uppercase; }
        table.items td { padding: 6px; border-bottom: 1px solid #E2E8F0; }
        .total-row td { font-weight: bold; border-top: 2px solid #0F172A; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Packing Slip</h1>
        <p>{{ $transaction->reference_no }} | {{ \Carbon\Carbon::parse($transaction->created_at)->format('M d, Y') }}</p>
    </div>
    <div class="details">
        <table>
            <tr><td><strong>Customer:</strong> {{ $transaction->customer_name ?? 'N/A' }}</td></tr>
            <tr><td><strong>Processed by:</strong> {{ $transaction->user_name }}</td></tr>
        </table>
    </div>
    <table class="items">
        <thead><tr><th>Item</th><th>SKU</th><th>Qty</th></tr></thead>
        <tbody>
            @foreach($items as $item)
            <tr><td>{{ $item->product_name }}</td><td>{{ $item->product_sku }}</td><td>{{ $item->quantity }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
