<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h1>Invoice {{ $invoice->invoice_number }}</h1>
    <p>Customer: {{ $account->company_name }}</p>
    <p>Order: {{ $order->order_number }}</p>
    <p>Issued: {{ optional($invoice->issued_at)->format("d M Y") }}</p>
    <p>Due: {{ optional($invoice->due_at)->format("d M Y") }}</p>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>SKU</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->sku }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->unit_price, 2) }}</td>
                    <td>${{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p style="margin-top:16px;">Subtotal: ${{ number_format($invoice->subtotal, 2) }}</p>
    <p>Tax: ${{ number_format($invoice->tax_total, 2) }}</p>
    <p><strong>Grand Total: ${{ number_format($invoice->grand_total, 2) }}</strong></p>
</body>
</html>
