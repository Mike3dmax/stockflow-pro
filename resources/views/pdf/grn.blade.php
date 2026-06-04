<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Goods Received Note — {{ $transaction->reference_no }}</title>
    <style>
        body { font-family: 'Inter', sans-serif; font-size: 12px; color: #334155; }
        .header { border-bottom: 2px solid #10B981; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { color: #0F172A; font-size: 20px; margin: 0; }
        .details { margin-bottom: 20px; }
        .details table { width: 100%; }
        .details td { padding: 3px 0; font-size: 11px; }
        table.items { width: 100%; border-collapse: collapse; }
        table.items th { background: #F1F5F9; text-align: left; padding: 8px 6px; font-size: 10px; text-transform: uppercase; }
        table.items td { padding: 6px; border-bottom: 1px solid #E2E8F0; }
        .signatures { margin-top: 40px; }
        .signatures div { display: inline-block; width: 45%; }
        .signatures hr { margin-top: 30px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Goods Received Note</h1>
        <p>{{ $transaction->reference_no }} | {{ \Carbon\Carbon::parse($transaction->created_at)->format('M d, Y') }}</p>
    </div>
    <div class="details">
        <table>
            <tr><td><strong>Supplier:</strong> {{ $transaction->supplier_name ?? 'N/A' }}</td></tr>
            <tr><td><strong>Received by:</strong> {{ $transaction->user_name }}</td></tr>
        </table>
    </div>
    <table class="items">
        <thead><tr><th>Item</th><th>SKU</th><th>Qty Received</th><th>Unit Price</th><th>Total</th></tr></thead>
        <tbody>
            @foreach($items as $item)
            <tr><td>{{ $item->product_name }}</td><td>{{ $item->product_sku }}</td><td>{{ $item->quantity }}</td><td>${{ number_format($item->unit_price, 2) }}</td><td>${{ number_format($item->total_price, 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>
    <div class="signatures">
        <div>Received by: <hr></div>
        <div>Verified by: <hr></div>
    </div>
</body>
</html>
