<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Stock Report</title>
    <style>
        body { font-family: 'Inter', sans-serif; font-size: 11px; color: #334155; }
        .header { border-bottom: 2px solid #0F172A; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { color: #0F172A; font-size: 22px; margin: 0; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #F1F5F9; text-align: left; padding: 8px 6px; font-size: 9px; text-transform: uppercase; }
        td { padding: 5px 6px; border-bottom: 1px solid #E2E8F0; }
        .footer { margin-top: 20px; text-align: right; font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Stock Report</h1>
        <p>Generated on {{ now()->format('M d, Y H:i') }}</p>
    </div>
    <table>
        <thead><tr><th>SKU</th><th>Name</th><th>Category</th><th>Stock</th><th>Price</th><th>Value</th></tr></thead>
        <tbody>
            @foreach($products as $p)
            <tr>
                <td>{{ $p->sku }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->category_name ?? '—' }}</td>
                <td>{{ $p->current_stock }}</td>
                <td>${{ number_format($p->price, 2) }}</td>
                <td>${{ number_format($p->current_stock * $p->price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">Total Inventory Value: ${{ number_format($totalValue, 2) }}</div>
</body>
</html>
