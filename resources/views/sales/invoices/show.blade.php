@extends('layouts.app')

@section('title', 'Invoice Details')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Invoice Details</h4>
    <div>
        <a href="{{ route('invoices.pdf', $invoice->id) }}" class="btn btn-outline-secondary" target="_blank">
            <i class="bi bi-file-pdf"></i> PDF
        </a>
        <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-receipt me-2"></i>Invoice Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted" style="width: 140px;">Invoice #</th>
                        <td>{{ $invoice->invoice_number }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Customer</th>
                        <td>{{ $invoice->customer->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Date</th>
                        <td>{{ $invoice->created_at->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Due Date</th>
                        <td>{{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('d-m-Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status</th>
                        <td>
                            @php
                                $statusColors = ['paid' => 'success', 'pending' => 'warning', 'overdue' => 'danger', 'cancelled' => 'secondary', 'draft' => 'info'];
                                $color = $statusColors[$invoice->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }}">{{ ucfirst($invoice->status) }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-currency-dollar me-2"></i>Amounts</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted">Subtotal</th>
                        <td class="text-end">{{ number_format($invoice->items->sum(fn($i) => ($i->quantity * $i->unit_price) - ($i->discount ?? 0)), 2) }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Discount</th>
                        <td class="text-end">{{ number_format($invoice->discount ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tax</th>
                        <td class="text-end">{{ number_format($invoice->tax ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="fw-bold">Total</th>
                        <td class="text-end fw-bold fs-5">{{ number_format($invoice->total, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Paid Amount</th>
                        <td class="text-end text-success">{{ number_format($invoice->payments->sum('amount') ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Due Amount</th>
                        <td class="text-end {{ $invoice->total - ($invoice->payments->sum('amount') ?? 0) > 0 ? 'text-danger' : 'text-success' }}">
                            {{ number_format($invoice->total - ($invoice->payments->sum('amount') ?? 0), 2) }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-semibold"><i class="bi bi-list me-2"></i>Items</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th class="text-end">Quantity</th>
                        <th class="text-end">Unit Price</th>
                        <th class="text-end">Discount</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoice->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->product->name ?? '-' }} ({{ $item->product->sku ?? '' }})</td>
                            <td class="text-end">{{ $item->quantity }}</td>
                            <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-end">{{ number_format($item->discount ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format(($item->quantity * $item->unit_price) - ($item->discount ?? 0), 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">No items.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end">Total</th>
                        <th class="text-end">{{ number_format($invoice->total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

@if($invoice->payments->count())
<div class="card mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-semibold"><i class="bi bi-credit-card me-2"></i>Payments</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Reference</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->payments as $payment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') : '-' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                            <td>{{ $payment->reference ?? '-' }}</td>
                            <td class="text-end">{{ number_format($payment->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total Paid</th>
                        <th class="text-end">{{ number_format($invoice->payments->sum('amount'), 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endif
@endsection
