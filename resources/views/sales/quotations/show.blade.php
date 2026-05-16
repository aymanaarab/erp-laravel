@extends('layouts.app')

@section('title', 'Quotation Details')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0">Quotation Details</h4>
    <a href="{{ route('quotations.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-file-earmark-text me-2"></i>Quotation Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted" style="width: 140px;">Quote #</th>
                        <td>{{ $quotation->quote_number }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Customer</th>
                        <td>{{ $quotation->customer->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Date</th>
                        <td>{{ $quotation->created_at->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Valid Until</th>
                        <td>{{ $quotation->valid_until ? \Carbon\Carbon::parse($quotation->valid_until)->format('d-m-Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status</th>
                        <td>
                            @php
                                $statusColors = ['draft' => 'secondary', 'sent' => 'info', 'approved' => 'success', 'rejected' => 'danger', 'converted' => 'primary'];
                                $color = $statusColors[$quotation->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }}">{{ ucfirst($quotation->status) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Created By</th>
                        <td>{{ $quotation->creator->name ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-currency-dollar me-2"></i>Amount</h5>
            </div>
            <div class="card-body">
                <div class="text-center py-3">
                    <div class="text-muted small">Total Amount</div>
                    <div class="fw-bold fs-2">{{ number_format($quotation->amount, 2) }}</div>
                </div>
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
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quotation->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->product->name ?? '-' }} ({{ $item->product->sku ?? '' }})</td>
                            <td class="text-end">{{ $item->quantity }}</td>
                            <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-end">{{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">No items.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total</th>
                        <th class="text-end">{{ number_format($quotation->amount, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
