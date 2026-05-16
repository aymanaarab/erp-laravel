<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; }
        .header { border-bottom: 2px solid #0d6efd; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #0d6efd; margin: 0; font-size: 28px; }
        .header p { margin: 2px 0; color: #666; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { vertical-align: top; padding: 5px 10px; }
        .info-table .label { font-weight: bold; color: #666; width: 120px; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .items-table th { background: #0d6efd; color: #fff; padding: 8px 10px; text-align: left; font-size: 11px; }
        .items-table th.right { text-align: right; }
        .items-table td { padding: 8px 10px; border-bottom: 1px solid #ddd; }
        .items-table td.right { text-align: right; }
        .totals-table { width: 300px; margin-left: auto; }
        .totals-table td { padding: 5px 10px; }
        .totals-table .label { text-align: right; font-weight: bold; }
        .totals-table .value { text-align: right; }
        .totals-table .grand-total { font-size: 16px; font-weight: bold; color: #0d6efd; }
        .footer { margin-top: 40px; padding-top: 15px; border-top: 1px solid #ddd; text-align: center; color: #999; font-size: 11px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .badge-success { background: #d1e7dd; color: #0f5132; }
        .badge-warning { background: #fff3cd; color: #664d03; }
        .badge-danger { background: #f8d7da; color: #842029; }
    </style>
</head>
<body>
    <div class="header">
        <table style="width:100%;">
            <tr>
                <td>
                    <h1>INVOICE</h1>
                    <p><strong>Invoice #:</strong> {{ $invoice->invoice_number }}</p>
                    <p><strong>Date:</strong> {{ $invoice->created_at->format('d-m-Y') }}</p>
                    <p><strong>Due Date:</strong> {{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('d-m-Y') : 'N/A' }}</p>
                </td>
                <td style="text-align:right; vertical-align:top;">
                    <p><strong>Status:</strong>
                        @php
                            $statusColors = ['paid' => 'badge-success', 'pending' => 'badge-warning', 'overdue' => 'badge-danger', 'cancelled' => 'badge-secondary', 'draft' => 'badge-info'];
                            $class = $statusColors[$invoice->status] ?? 'badge-secondary';
                        @endphp
                        <span class="badge {{ $class }}">{{ ucfirst($invoice->status) }}</span>
                    </p>
                </td>
            </tr>
        </table>
    </div>

    <table class="info-table">
        <tr>
            <td style="width:50%;">
                <strong>From:</strong><br>
                Your Company Name<br>
                123 Business Street<br>
                City, State ZIP<br>
                Email: company@example.com
            </td>
            <td style="width:50%;">
                <strong>Bill To:</strong><br>
                {{ $invoice->customer->name ?? 'N/A' }}<br>
                {{ $invoice->customer->address ?? '' }}<br>
                {{ $invoice->customer->city ?? '' }}{{ $invoice->customer->city && $invoice->customer->state ? ', ' : '' }}{{ $invoice->customer->state ?? '' }} {{ $invoice->customer->zip ?? '' }}<br>
                {{ $invoice->customer->country ?? '' }}
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th class="right">Quantity</th>
                <th class="right">Unit Price</th>
                <th class="right">Discount</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoice->items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->product->name ?? '-' }} ({{ $item->product->sku ?? '' }})</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">{{ number_format($item->unit_price, 2) }}</td>
                    <td class="right">{{ number_format($item->discount ?? 0, 2) }}</td>
                    <td class="right">{{ number_format(($item->quantity * $item->unit_price) - ($item->discount ?? 0), 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;">No items.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <td class="label">Subtotal:</td>
            <td class="value">{{ number_format($invoice->items->sum(fn($i) => ($i->quantity * $i->unit_price) - ($i->discount ?? 0)), 2) }}</td>
        </tr>
        <tr>
            <td class="label">Discount:</td>
            <td class="value">{{ number_format($invoice->discount ?? 0, 2) }}</td>
        </tr>
        <tr>
            <td class="label">Tax:</td>
            <td class="value">{{ number_format($invoice->tax ?? 0, 2) }}</td>
        </tr>
        <tr class="grand-total">
            <td class="label">Total:</td>
            <td class="value">{{ number_format($invoice->total, 2) }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>Thank you for your business!</p>
        <p>Generated on {{ now()->format('d-m-Y H:i') }}</p>
    </div>
</body>
</html>
